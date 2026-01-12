// Terraform skeleton for ECS Fargate + ECR + RDS (Aurora) + ALB
// Fill in variables in variables.tf and run `terraform init` then `terraform apply`.

terraform {
  required_providers {
    aws = {
      source = "hashicorp/aws"
      version = ">= 4.0"
    }
  }
}

provider "aws" {
  region = var.region
}

// Example: create an ECR repo to push your Laravel image
resource "aws_ecr_repository" "app" {
  name = "cloudretail-app"
  image_scanning_configuration {
    scan_on_push = true
  }
  encryption_configuration {
    encryption_type = "AES256"
  }
}

// ECS cluster
resource "aws_ecs_cluster" "main" {
  name = "cloudretail-cluster"
}

// RDS (Aurora Serverless v2 recommended for autoscaling) - skeleton
resource "aws_rds_cluster" "aurora" {
  cluster_identifier = "cloudretail-db"
  engine = "aurora-mysql"
  master_username = var.db_master_username
  master_password = var.db_master_password
  skip_final_snapshot = true
  storage_encrypted = true
}

// NOTE: You will need VPC, subnets, security groups and IAM roles.
// Use the terraform-aws-modules/vpc/aws module to create a multi-AZ VPC.
