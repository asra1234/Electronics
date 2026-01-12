Quick SAM guide for Inventory Lambda

1. Build locally (requires AWS SAM CLI and Docker):

```bash
cd functions/sam
sam build
sam local invoke InventoryFunction -e events/get-inventory.json
sam local start-api
```

2. Deploy to AWS:

```bash
sam deploy --guided
```

3. Notes:

-   The template defines a DynamoDB table and gives the Lambda read access.
-   `CodeUri` points to `functions/` where `inventory_service.py` already exists.
