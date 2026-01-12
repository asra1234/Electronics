output "ecr_repo_url" {
  value = aws_ecr_repository.app.repository_url
}

output "ecs_cluster_name" {
  value = aws_ecs_cluster.main.name
}

output "rds_cluster_endpoint" {
  value = aws_rds_cluster.aurora.endpoint
}
