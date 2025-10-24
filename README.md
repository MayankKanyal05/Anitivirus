# Lost & Found Management System

A comprehensive web-based system for managing lost and found items with admin approval workflow and automatic matching capabilities.

## Features

### User Features
- **User Registration & Login**: Secure authentication system
- **Report Lost Items**: Users can report lost items with photos
- **Report Found Items**: Users can report found items with photos
- **View Items**: Browse approved lost and found items
- **Search Items**: Search through items by name, location, or description
- **Image Upload**: Upload photos of items for better identification

### Admin Features
- **Admin Dashboard**: Comprehensive admin panel
- **Item Approval**: Approve or reject reported items
- **Automatic Matching**: AI-powered matching between lost and found items
- **Statistics**: View system statistics and analytics
- **User Management**: Manage user accounts and permissions

### Technical Features
- **Responsive Design**: Works on desktop, tablet, and mobile
- **Image Upload**: Support for JPG, PNG, GIF, and WebP images
- **Search Algorithm**: Advanced search with similarity matching
- **Security**: Password hashing, SQL injection prevention
- **AJAX**: Dynamic content loading without page refresh

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- GD extension for image processing

### Setup Instructions

1. **Clone or Download** the project files to your web server directory

2. **Configure Database**:
   - Create a MySQL database named `lost_and_found`
   - Update database credentials in `config/database.php` if needed

3. **Run Setup Script**:
   - Open `setup.php` in your browser
   - This will create all necessary tables and insert default admin user

4. **Set Permissions**:
   - Make sure the `uploads/` directory is writable
   - Set appropriate file permissions (755 for directories, 644 for files)

5. **Access the System**:
   - Open `index.php` in your browser
   - Use the default admin credentials to log in

### Default Admin Credentials
- **Email**: admin@lostandfound.com
- **Password**: admin123

## File Structure

```
lost-and-found-system/
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet
│   └── js/
│       └── main.js           # JavaScript functionality
├── config/
│   └── database.php          # Database configuration
├── includes/
│   ├── auth.php              # Authentication system
│   ├── item_manager.php      # Item management functions
│   └── file_upload.php       # File upload handling
├── api/
│   ├── search.php            # Search API endpoint
│   ├── get_items.php         # Get items API endpoint
│   ├── admin_actions.php     # Admin actions API
│   └── get_statistics.php    # Statistics API
├── database/
│   └── schema.sql            # Database schema
├── uploads/                  # Image upload directory
├── index.php                 # Main login/registration page
├── user_dashboard.php        # User dashboard
├── admin_dashboard.php       # Admin dashboard
├── setup.php                 # Database setup script
└── README.md                 # This file
```

## Database Schema

### Users Table
- `id`: Primary key
- `name`: User's full name
- `email`: Unique email address
- `password`: Hashed password
- `role`: User role (user/admin)
- `created_at`, `updated_at`: Timestamps

### Lost Items Table
- `id`: Primary key
- `user_id`: Foreign key to users table
- `item_name`: Name of the lost item
- `description`: Detailed description
- `category`: Item category
- `location`: Where the item was lost
- `date_lost`: Date when item was lost
- `image_path`: Path to uploaded image
- `status`: Approval status (Pending/Approved/Rejected/Matched)
- `created_at`, `updated_at`: Timestamps

### Found Items Table
- Similar structure to lost items table
- `date_found`: Date when item was found

### Matches Table
- `id`: Primary key
- `lost_item_id`: Foreign key to lost_items table
- `found_item_id`: Foreign key to found_items table
- `match_status`: Match status (Possible Match/Confirmed Match/Rejected)
- `admin_notes`: Admin notes about the match
- `created_at`, `updated_at`: Timestamps

## Usage

### For Users
1. **Register**: Create a new account
2. **Login**: Access your dashboard
3. **Report Items**: Report lost or found items with photos
4. **Search**: Search for items using keywords
5. **View Items**: Browse approved items

### For Admins
1. **Login**: Use admin credentials
2. **Review Items**: Approve or reject pending items
3. **Run Matching**: Execute automatic matching algorithm
4. **View Statistics**: Monitor system usage and performance
5. **Manage Matches**: Review and confirm potential matches

## API Endpoints

### Search Items
- **URL**: `/api/search.php`
- **Method**: POST
- **Parameters**: `search_term`
- **Returns**: JSON array of matching items

### Get Items
- **URL**: `/api/get_items.php`
- **Method**: GET
- **Parameters**: `type` (lost/found), `status` (Approved/Pending)
- **Returns**: JSON array of items

### Admin Actions
- **URL**: `/api/admin_actions.php`
- **Method**: POST
- **Parameters**: `action` (approve/reject/match), `type`, `id`
- **Returns**: JSON response with success status

### Statistics
- **URL**: `/api/get_statistics.php`
- **Method**: GET
- **Returns**: JSON object with system statistics

## Security Features

- **Password Hashing**: All passwords are hashed using PHP's password_hash()
- **SQL Injection Prevention**: All queries use prepared statements
- **File Upload Security**: Restricted file types and size limits
- **Session Management**: Secure session handling
- **Input Validation**: All user inputs are validated and sanitized

## Customization

### Adding New Categories
Edit the category options in the form select elements in `user_dashboard.php` and `admin_dashboard.php`.

### Modifying Matching Algorithm
The matching algorithm is in the `matchItems()` method in `includes/item_manager.php`. You can adjust the similarity thresholds and matching criteria.

### Styling
Modify `assets/css/style.css` to change the appearance of the system.

## Troubleshooting

### Common Issues

1. **Database Connection Error**:
   - Check database credentials in `config/database.php`
   - Ensure MySQL server is running
   - Verify database exists

2. **Image Upload Issues**:
   - Check `uploads/` directory permissions
   - Verify GD extension is installed
   - Check file size limits

3. **Permission Errors**:
   - Set proper file permissions (755 for directories, 644 for files)
   - Ensure web server has write access to uploads directory

### Error Logs
Check your web server error logs for detailed error messages.

## Support

For technical support or feature requests, please contact the development team.

## License

This project is open source and available under the MIT License.