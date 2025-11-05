# Vigil Frontend v2 API Documentation

This directory contains documentation for the Vigil Frontend v2 API.

## Contents

- `API_DOCUMENTATION.md` - Comprehensive API documentation in Markdown format
- `Vigil_Frontend_API.postman_collection.json` - Postman collection with pre-configured API requests

## Using the API Documentation

The `API_DOCUMENTATION.md` file contains detailed information about:
- API endpoints
- Request and response formats
- Authentication
- Error handling
- Pagination
- Filtering and searching

Use this document as a reference when implementing API integrations.

## Using the Postman Collection

1. Download [Postman](https://www.postman.com/downloads/)
2. Import the `Vigil_Frontend_API.postman_collection.json` file
3. Set up the environment variables:
   - `base_url`: The base URL of your API (e.g., `http://localhost:8000`)
   - `auth_token`: Your authentication token (obtained after login)

### Authentication Workflow

1. Use the "Login" request in the Authentication folder to get your token
2. Copy the token from the response
3. Update the `auth_token` environment variable with your token
4. All other requests will automatically use this token

## Development Guidelines

When extending the API:

1. Follow the same RESTful patterns shown in the documentation
2. Use consistent response formats
3. Implement proper validation
4. Add appropriate error handling
5. Update this documentation with any new endpoints

## Support

For any questions or issues related to the API, please contact the development team. 