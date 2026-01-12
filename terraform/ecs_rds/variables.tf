variable "region" {
  type    = string
  default = "eu-west-1"
}

variable "db_master_username" {
  type = string
}

variable "db_master_password" {
  type = string
  sensitive = true
}

variable "vpc_id" {
  type = string
  default = ""
}
