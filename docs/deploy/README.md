Deployment (Terraform) — quickstart

Prerequisites
- Terraform 1.0+
- AWS credentials configured (e.g., `AWS_ACCESS_KEY_ID` / `AWS_SECRET_ACCESS_KEY`), or use an assumed role

Quickstart (local)

1. Initialize Terraform:

```bash
cd terraform
terraform init
```

2. Review plan (uses defaults in `variables.tf`):

```bash
terraform plan
```

3. Apply (creates minimal skeleton resources — **use a sandbox account**):

```bash
terraform apply
```

Notes
- This is a skeleton to get started. Modules (`vpc`, `ecs`) are minimal and intended as a starting point. Extend modules to add subnets, ALB, ECS task definitions, IAM roles, RDS/Aurora, and more.
- For CI/CD, prefer Terraforms remote state (S3 + DynamoDB locking) and run `terraform apply` from a CI runner with least-privileged deploy role.
