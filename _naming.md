# Naming Convention

## Routes
- kebab-case
- First parts single
- Last part plural
```php
https://localhost:8000/api/posts
https://localhost:8000/api/post-statuses
https://localhost:8000/api/user-activities
https://localhost:8000/api/order-detail-items
```

## Tables
- lower_snake_case
- First parts single
- Last part plural
```php
users
post_statuses
user_activities
order_details
order_detail_items
post_status_parts
```

## Models
- PascalCase
- All parts single
```php
Post
PostStatus
PostStatusPart
OrderDetail
OrderDetailItem
```

## Controllers
- PascalCase
- All parts single
- Add Controller as a suffix
```php
PostController
PostStatusController
PostStatusPartController
OrderDetailController
OrderDetailItemController
```

