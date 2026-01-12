**Cloud Architecture Overview**

Goal: convert the monolith into a cloud-native, highly-available platform on AWS with two deploy options: (A) containerized microservices on ECS/Fargate and (B) serverless Lambdas behind API Gateway. Focus: resilience, encryption, observability, and event-driven synchronization.

1. Option A — ECS / Fargate (primary)

-   Fronting: ALB (TLS) + Route53; WAF + rate limiting.
-   Services: multiple ECS services (web, api, workers, cron) running Fargate tasks behind ALB/target groups.
-   Data: Amazon Aurora (MySQL-compatible) with encryption at rest (KMS), Multi-AZ and automated backups; read replicas for scale.
-   Cache/Session: ElastiCache (Redis) cluster (multi-AZ). Sessions stored in Redis or DynamoDB (if needed for serverless parity).
-   Queue/Eventing: SQS for point-to-point queues; EventBridge/SNS for pub/sub events between services.
-   Storage: S3 for assets + lifecycle rules; signed URLs for uploads.
-   Secrets: AWS Secrets Manager (DB credentials/keys) and Parameter Store for config.
-   Observability: CloudWatch logs + metrics, X-Ray for tracing, Prometheus/Grafana optional via sidecar.
-   Networking: VPC with private subnets for DB/cache, public subnets for ALB; security groups least privilege.
-   Resilience: Auto-scaling, health checks, circuit-breaker pattern in client libs, retries with exponential backoff, graceful shutdown hooks.

2. Option B — Serverless (alternative)

-   API: API Gateway for REST endpoints; Lambda functions for stateless endpoints and microservices.
-   Data: Aurora Serverless or RDS Proxy to manage connections, or DynamoDB for highly-scalable items (sessions/events). Ensure encryption and multi-AZ.
-   Async: SNS + SQS + EventBridge for event-driven flows; Lambdas triggered by SQS/SNS.
-   Cache: ElastiCache accessible via VPC (or use DAX / DynamoDB where applicable).
-   Storage/Assets: S3 + CloudFront for CDN.
-   Observability: CloudWatch + X-Ray; Lambda insights.

3. Bounded Contexts & Decomposition

-   Orders service: manages order lifecycle, writes to Orders DB (or dedicated schema); publishes OrderCreated/OrderUpdated events.
-   Inventory service: owns stock counts; subscribes to events and exposes queries via API or read-models.
-   Payments service: interacts with payment gateway (Stripe); emits PaymentSucceeded/Failed events; strong security and PCI considerations.
-   Auth/User/Profile: central Auth service (Cognito or self-hosted OAuth) for tokens; integrate with API Gateway authorizers.

4. Data Strategy

-   Single primary relational store (Aurora) for transactional consistency; consider CQRS for read-scale (materialized read replicas or DynamoDB read models).
-   Event-driven eventual consistency between services; use EventBridge for routing and SQS for durable processing.

5. Security & Compliance

-   Encrypt at rest (KMS) and in transit (TLS). Use IAM roles for tasks and least-privilege policies.
-   Secrets in Secrets Manager; rotate credentials periodically.
-   WAF, Shield for DDoS protection, and logging to meet audit requirements.

6. Observability & Testing

-   Centralized logs to CloudWatch, structured JSON logs, X-Ray traces across services.
-   CI pipeline: run tests in containers (current approach) and infra tests via Terraform plan/apply in a sandbox.
-   Load testing: `k6` scripts targeted at API endpoints and events.

7. IaC Plan (high-level)

-   Terraform modules: `vpc`, `rds`, `ecs`, `alb`, `lambda`, `sqs`, `sns`, `eventbridge`, `redis`, `iam`, `secrets`.
-   Start with a `network` + `rds` + `ecs` minimal stack for proof-of-concept; add observability and monitoring next.

Next actions

-   Create Terraform skeleton modules for `vpc` and `ecs` (scaffold), and a minimal `deploy/README.md` describing deployment steps.
-   Draft sequence to extract `orders`, `inventory`, `payments` into separate services with API contracts (OpenAPI).

Files to add next: `terraform/` skeleton, `docs/diagrams/*` (mermaid), and `docs/deploy/README.md`.
