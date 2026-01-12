// Root Terraform configuration (skeleton)
terraform {
  required_version = ">= 1.0"
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = ">= 4.0"
    }
  }
}

provider "aws" {
  region = var.aws_region
}

module "vpc" {
  source = "./modules/vpc"
  name   = var.name_prefix
}

module "ecs" {
  source    = "./modules/ecs"
  name      = var.name_prefix
  vpc_id    = module.vpc.vpc_id
  subnet_ids = module.vpc.private_subnets
}
