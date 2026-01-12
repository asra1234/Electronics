variable "aws_region" {
  description = "AWS region"
  type        = string
  default     = "us-east-1"
}

variable "name_prefix" {
  description = "Resource name prefix"
  type        = string
  default     = "electrons-app"
}

variable "container_image" {
  description = "ECR image URI for the application (example: <account>.dkr.ecr.us-east-1.amazonaws.com/electronics-app:latest)"
  type        = string
  default     = ""
}
