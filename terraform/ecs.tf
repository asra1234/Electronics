module "ecs_app" {
  source = "./modules/ecs"
  name   = var.name_prefix

  aws_region         = var.aws_region
  vpc_id             = module.vpc.vpc_id
  public_subnet_ids  = module.vpc.public_subnets
  private_subnet_ids = module.vpc.private_subnets

  # Provide a real ECR image URI here before applying
  container_image = var.container_image
  container_port  = 80
  desired_count   = 1
}
