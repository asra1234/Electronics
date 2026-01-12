AWS Step-by-Step Playbook — CloudRetail Hybrid (ECS + Lambda)

Purpose

-   This document guides a complete beginner through deploying your Laravel e-commerce project to AWS using a hybrid approach: ECS Fargate for the main app and Lambda functions for serverless microservices (inventory). It lists every small step, commands to run on Windows, and notes about costs and safety.

Assumptions and prerequisites

-   You have access to the Laravel repo at the workspace root.
-   You installed Docker Desktop and verified `docker` & `docker compose`.
-   You are on Windows with PowerShell available.
-   Installations you will need (links are official):
    -   AWS Console account: https://aws.amazon.com/
    -   AWS CLI v2: https://docs.aws.amazon.com/cli/latest/userguide/getting-started-install.html
    -   Docker Desktop: https://www.docker.com/get-started
    -   Terraform (optional but recommended): https://learn.hashicorp.com/tutorials/terraform/install-cli
    -   AWS SAM CLI (for Lambda local testing): https://docs.aws.amazon.com/serverless-application-model/latest/developerguide/serverless-sam-cli-install.html
    -   Git (for branch/commits)

High-level phases (what we'll do)

1. Safety & account setup
2. Local tooling & repo snapshot
3. IAM user, MFA, and CLI config
4. S3 and artifact storage
5. Build and push Docker image to ECR
6. Terraform/IaC skeleton and VPC
7. RDS/Aurora encrypted database for Laravel
8. ECS Fargate service + ALB (multi-AZ)
9. Lambda (inventory) via SAM + DynamoDB
10. EventBridge/SNS+SQS for realtime sync
11. CI/CD (GitHub Actions) for build & deploy
12. Monitoring, tracing, and alerts
13. Testing and reporting
14. Clean-up and cost control

Detailed steps (do them in order)

Phase 0 — Safety & billing awareness

-   Create an AWS account if you don't have one. Use your student email if your instructor gave credits.
-   In the AWS Console: Services → Billing → Budgets → Create budget → Cost budget. Set a low alert (e.g., $5) to avoid surprises.
-   Note: Using RDS and multiple AZs costs money. For development, use smaller instance sizes or free-tier eligible services.

Phase 1 — Repo snapshot & branch (local)

1. Open PowerShell in the project root (`D:\ECDWA-2\project\Electronics`).
2. Create a branch to work on so you can revert if needed:

```powershell
git checkout -b cloud-refactor
git add -A
git commit -m "Snapshot before cloud refactor"
```

Phase 2 — Create an IAM admin user and enable MFA (Console recommended)

1. Sign in to the AWS Management Console with your root account (only to create an admin user).
2. Open IAM → Users → Add users.
    - Username: `cloudretail-admin` (or your name)
    - Access type: check both `Programmatic access` and `AWS Management Console access`.
    - Console password: auto-generated or custom; require password change on first sign-in if using others.
3. On the permissions screen: Attach existing policies directly → search `AdministratorAccess` and attach (temporary for setup).
4. Finish and save the `Access key ID` and `Secret access key` securely (you will need them for `aws configure`).
5. Enable MFA for this user: IAM → Users → select user → Security credentials → Manage MFA device → choose `Virtual MFA device` → follow steps using an app like Google Authenticator.
6. Important: After initial provisioning and testing, replace `AdministratorAccess` with least-privilege policies.

Phase 3 — Install & configure AWS CLI (Windows)

1. Install AWS CLI v2 using Winget (PowerShell run as normal user):

```powershell
winget install --id Amazon.AWSCLI
```

2. Configure credentials (use the Access Key from IAM user):

```powershell
aws configure
# Enter Access Key ID
# Enter Secret Access Key
# Default region name: eu-west-1 (or choose your closest)
# Default output format: json
```

3. Verify the CLI works:

```powershell
aws sts get-caller-identity
```

Phase 4 — Create S3 bucket for artifacts and enable encryption

1. Pick a globally unique bucket name, e.g., `cloudretail-artifacts-yourinitials-2026`.
2. Create the bucket and enable server-side encryption (SSE-S3) via CLI:

```powershell
$bucket = "cloudretail-artifacts-yourinitials-2026"
aws s3 mb s3://$bucket --region eu-west-1
aws s3api put-bucket-encryption --bucket $bucket --server-side-encryption-configuration '{"Rules":[{"ApplyServerSideEncryptionByDefault":{"SSEAlgorithm":"AES256"}}]}'
```

Phase 5 — Build and push Docker image to ECR

1. Create an ECR repository (CLI):

```powershell
$REGION = "eu-west-1"
$REPO = "cloudretail-app"
$ACCOUNT = $(aws sts get-caller-identity --query Account --output text)
aws ecr create-repository --repository-name $REPO --region $REGION
```

2. Authenticate Docker to ECR and push the image:

```powershell
aws ecr get-login-password --region $REGION | docker login --username AWS --password-stdin $ACCOUNT.dkr.ecr.$REGION.amazonaws.com
# Build the image (if you haven't already)
docker build -t electronics-app:prod .
# Tag and push
docker tag electronics-app:prod $ACCOUNT.dkr.ecr.$REGION.amazonaws.com/$REPO:latest
docker push $ACCOUNT.dkr.ecr.$REGION.amazonaws.com/$REPO:latest
```

Notes:

-   If your `Dockerfile` requires build args or a different context, update the build command accordingly.
-   If push fails due to lack of permissions, ensure IAM user can access ECR (AmazonEC2ContainerRegistryFullAccess temporarily).

Phase 6 — Infrastructure as Code (Terraform) — skeleton & initialization
We have a skeleton under `terraform/ecs_rds`. We'll expand it next. Basic steps to initialize Terraform:

1. Install Terraform (if not installed).
2. From `terraform/ecs_rds` folder:

```powershell
cd terraform/ecs_rds
terraform init
```

3. Create a `terraform.tfvars` file (or pass vars in CLI). Example `terraform.tfvars`:

```
region = "eu-west-1"
db_master_username = "cloudadmin"
db_master_password = "YourStrongPassword123!"
```

4. Plan (dry-run):

```powershell
terraform plan -var-file="terraform.tfvars"
```

Phase 7 — VPC, subnets, and networking (Terraform recommended)

-   Use a community module to provision a secure multi-AZ VPC quickly: `terraform-aws-modules/vpc/aws`.
-   Example (add to `main.tf`):

```hcl
module "vpc" {
  source  = "terraform-aws-modules/vpc/aws"
  version = "~> 3.0"

  name = "cloudretail-vpc"
  cidr = "10.0.0.0/16"

  azs             = ["eu-west-1a","eu-west-1b"]
  public_subnets  = ["10.0.1.0/24","10.0.2.0/24"]
  private_subnets = ["10.0.11.0/24","10.0.12.0/24"]

  enable_nat_gateway = true
  single_nat_gateway = true
}
```

-   After adding VPC, run `terraform init` (if new modules) and `terraform plan` again.

Phase 8 — RDS/Aurora (encrypted) for Laravel

-   Choose Aurora MySQL (serverless v2 for cost effectiveness) or provisioned Aurora.
-   Example Terraform snippet (add to `main.tf`), ensure you refer to VPC subnets and security groups:

```hcl
resource "aws_kms_key" "rds_cmk" {
  description = "KMS key for RDS encryption"
}

resource "aws_rds_cluster" "aurora" {
  cluster_identifier = "cloudretail-aurora"
  engine = "aurora-mysql"
  master_username = var.db_master_username
  master_password = var.db_master_password
  kms_key_id = aws_kms_key.rds_cmk.id
  storage_encrypted = true
}
```

-   Important: create subnet group and security groups allowing the ECS tasks to reach the RDS instances on port 3306.

Phase 9 — ECS Fargate + ALB deployment

-   Overview: create ECS cluster, task definition (points to ECR image), service with Fargate launch type, ALB in front with listeners and target groups.
-   Key Terraform resources to add: `aws_ecs_cluster`, `aws_ecs_task_definition`, `aws_ecs_service`, `aws_lb` (Application Load Balancer), `aws_lb_target_group`, `aws_lb_listener`.
-   Minimal task definition note: set `networkMode = "awsvpc"` for Fargate, and provide IAM task role allowing RDS access (via Secrets Manager or env vars).
-   Example task definition fragment (simplified):

```hcl
resource "aws_ecs_task_definition" "app" {
  family                   = "cloudretail-app"
  requires_compatibilities = ["FARGATE"]
  network_mode             = "awsvpc"
  cpu                      = "512"
  memory                   = "1024"
  execution_role_arn       = aws_iam_role.ecs_task_execution.arn
  container_definitions    = jsonencode([
    {
      name = "app"
      image = "${aws_ecr_repository.app.repository_url}:latest"
      essential = true
      portMappings = [{ containerPort = 80, hostPort = 80 }]
      environment = [
        { name = "APP_ENV", value = "production" }
      ]
    }
  ])
}
```

-   Create an ALB and listener on port 443 (use ACM for TLS certificate) or port 80 for testing.
-   Ensure the ALB spans multiple AZs and target group uses `ip` target type for Fargate.

Phase 10 — Lambda microservice (inventory) with SAM and DynamoDB
We already scaffolded a SAM template under `functions/sam`.

1. Install AWS SAM CLI and Docker (if not already).
2. Build the Lambda locally and test using the sample event:

```powershell
cd functions/sam
sam build
sam local invoke InventoryFunction -e events/get-inventory.json
sam local start-api
# Visit the local API at http://127.0.0.1:3000/inventory/SKU-12345
```

3. Deploy to AWS using guided deploy (SAM will prompt for stack name, region, and create a bucket for artifacts if needed):

```powershell
sam deploy --guided
```

4. After deploy, SAM outputs the API endpoint and DynamoDB table name. The `InventoryFunction` will have environment var `DYNAMODB_TABLE` set.

Phase 11 — Real-time events: EventBridge & SQS

-   Design domain events (JSON schema) for `OrderCreated`, `InventoryChanged`, `PaymentSucceeded`.
-   From Laravel (ECS), publish events to EventBridge using AWS SDK (PHP):

PHP example snippet (composer require aws/aws-sdk-php):

```php
use Aws\EventBridge\EventBridgeClient;
$client = new EventBridgeClient(['region' => 'eu-west-1', 'version' => 'latest']);
$result = $client->putEvents([
  'Entries' => [[
    'Source' => 'cloudretail.orders',
    'DetailType' => 'OrderCreated',
    'Detail' => json_encode(['orderId' => 123, 'items' => [...]]),
    'EventBusName' => 'default'
  ]]
]);
```

-   Create EventBridge rules to route events to Lambdas or SQS queues for durable processing.
-   Use SQS with a Lambda consumer or another worker service to process heavy workloads asynchronously.

Phase 12 — CI/CD (GitHub Actions example)

-   Create `.github/workflows/ci-cd.yml` that:
    -   Builds Docker image
    -   Runs tests
    -   Pushes image to ECR
    -   Applies Terraform (or triggers CodePipeline)
-   Key secrets to store in GitHub: `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, and optionally `AWS_REGION`.

Sample job steps (pseudocode):

```yaml
jobs:
    build:
        runs-on: ubuntu-latest
        steps:
            - name: Checkout
              uses: actions/checkout@v3
            - name: Login to ECR
              uses: aws-actions/amazon-ecr-login@v1
            - name: Build and push
              run: |
                  docker build -t ${{ env.ECR_REPO }}:latest .
                  docker tag ...
                  docker push ...
            - name: Terraform Apply
              uses: hashicorp/terraform-github-actions@v1
              with:
                  tf_actions_version: 0.13.0
```

Phase 13 — Monitoring, tracing and security

-   Enable CloudWatch logs for Lambda (SAM template does this by default) and configure ECS task logging using `awslogs` driver.
-   Enable AWS X-Ray tracing for Lambda and instrument Laravel (X-Ray daemon as a sidecar/agent or use SDK instrumentation).
-   Enable CloudTrail, AWS Config, GuardDuty for security posture.
-   Create CloudWatch dashboards for key metrics: ALB 5xx, latency, ECS CPU, memory, RDS CPU, free storage.

Phase 14 — Testing & performance

-   Unit tests: run `phpunit` locally in container or GitHub Actions.
-   Integration tests: after deploy, use Postman or automated scripts to exercise endpoints.
-   Load testing: use `k6` or `locust` to simulate traffic; test autoscaling triggers and measure latency.

Phase 15 — Clean up (cost control)
When you're done with experiments, destroy resources to avoid charges:

-   Remove Terraform-managed resources:

```powershell
cd terraform/ecs_rds
terraform destroy -var-file="terraform.tfvars"
```

-   Remove SAM stack (if deployed):

```powershell
sam delete
```

-   Delete S3 bucket (after cleaning objects):

```powershell
aws s3 rb s3://your-bucket-name --force
```

Appendix — Useful command snippets

-   Get account ID:

```powershell
aws sts get-caller-identity --query Account --output text
```

-   List ECR images:

```powershell
aws ecr list-images --repository-name cloudretail-app
```

-   Describe RDS clusters:

```powershell
aws rds describe-db-clusters
```

-   Invoke Lambda (test):

```powershell
aws lambda invoke --function-name InventoryFunction out.json
```

Deliverables mapping to assignment

-   Architecture diagrams: create diagrams showing VPC, AZs, ECS, ALB, RDS, DynamoDB, Lambda, EventBridge, and flows.
-   Source code: push Terraform, SAM template, Lambda code (in `functions/`), and any modified Laravel integration code to the repo.
-   Testing report: include unit/integration/k6 results with graphs and recommended improvements.
-   Final report and slides: summarize design choices, security, scaling, costs, and trade-offs.

Next steps I can take for you

-   Expand `terraform/ecs_rds` to produce a complete working Terraform plan for VPC, ECS, ALB and RDS (I can add files and test `terraform plan`).
-   Add GitHub Actions workflow that builds and deploys automatically.
-   Run a local SAM test for the `inventory_service.py` Lambda.

Tell me which next step you want me to perform (expand Terraform, add CI pipeline, or run SAM locally). If you want the full Terraform built now, say "Expand Terraform" and I'll scaffold the VPC, ECS task/service, ALB, security groups, IAM roles, and an RDS subnet group ready to `terraform apply`.
