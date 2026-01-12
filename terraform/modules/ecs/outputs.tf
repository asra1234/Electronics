
output "cluster_id" {
  value = aws_ecs_cluster.this.id
}

output "service_name" {
  value = aws_ecs_service.service.name
}

output "alb_dns" {
  value = aws_lb.alb.dns_name
}
