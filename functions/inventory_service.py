import json
import os
import boto3
from botocore.exceptions import ClientError

# Initialize DynamoDB client
dynamodb = boto3.resource('dynamodb')
table_name = os.environ.get('DYNAMODB_TABLE')

def check_inventory(event, context):
    """
    Lambda function to check inventory for a given product ID.
    Triggered by API Gateway GET /inventory/{productId}
    """
    
    # Get productId from path parameters
    try:
        product_id = event['pathParameters']['productId']
    except (KeyError, TypeError):
        return {
            "statusCode": 400,
            "body": json.dumps({"error": "Missing productId in path"})
        }

    # Simulate inventory check (replace with real DB call or logic)
    # For demo purposes, we'll return random stock or check DynamoDB if table exists
    
    # Start with a mock response for fallback/demo
    # In a real scenario, we would query the User's RDS or the DynamoDB table defined in serverless.yml
    
    try:
        if table_name:
            table = dynamodb.Table(table_name)
            response = table.get_item(Key={'productId': product_id})
            item = response.get('Item')
            
            if item:
                stock = int(item.get('stock', 0))
                status = "In Stock" if stock > 0 else "Out of Stock"
            else:
                # Mock data if not found in DB (for easy testing without populating DB)
                stock = 50
                status = "In Stock (Mock)"
        else:
            stock = 0
            status = "Database Configuration Error"

    except ClientError as e:
        print(e)
        return {
            "statusCode": 500,
            "body": json.dumps({"error": str(e)})
        }

    response_body = {
        "productId": product_id,
        "stock": stock,
        "status": status,
        "service": "AWS Lambda Inventory Service",
        "region": os.environ.get('AWS_REGION', 'unknown')
    }

    return {
        "statusCode": 200,
        "headers": {
            "Content-Type": "application/json",
            "Access-Control-Allow-Origin": "*"
        },
        "body": json.dumps(response_body)
    }
