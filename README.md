# DB Credentials Fetch & Store

A PHP Object-Oriented application that reads SAM Broadcaster's XML configuration and generates a `dbconfig.php` file for database connectivity.

## Overview

This application provides a clean, maintainable approach to database credential management by:

1. **Reading SAM Broadcaster XML**: Automatically extracts database credentials and picture directories from SAM Broadcaster's configuration file
2. **Generating dbconfig.php**: Creates a clean, standalone configuration file that can be included in your application
3. **Error Handling**: Comprehensive error handling and validation
4. **Web Interface**: User-friendly web-based setup option

## Project Structure

### Core Files

- **`index.php`** - Main landing page with navigation and project overview
- **`setup.php`** - Web-based setup interface for configuration management
- **`XmlConfigManager.php`** - Core class for XML parsing and configuration generation
- **`dbconfig.php`** - Generated configuration file (created by the application)
- **`README.md`** - This documentation file

## Features

### 🔄 XML Configuration Reading
- Automatically reads SAM Broadcaster's `SAMBC.core.xml` file
- Extracts database credentials (host, port, username, password, database)
- Extracts picture directory paths (local and web)
- Handles XML parsing errors gracefully

### 📁 dbconfig.php Generation
- Generates a clean, standalone PHP configuration file
- Includes database connection variables
- Includes picture directory variables
- Includes error handling and connection testing
- Properly escaped and formatted for security

### 🛠️ Web Interface
- **User-friendly setup page** with form validation
- **Custom XML paths** support for custom SAM Broadcaster installation locations
- **Real-time configuration summary** and status display
- **One-click configuration generation**

### 🔍 Validation and Testing
- XML file existence and readability validation
- Database connection testing
- Configuration completeness validation
- Detailed error reporting

## Quick Start

### Web-Based Setup (Recommended)

1. Navigate to `index.php` in your web browser
2. Click "Launch Web Setup" to access the configuration interface
3. Optionally specify a custom XML file path
4. Click "Load XML and Generate Config"
5. Review the configuration summary
6. The `dbconfig.php` file will be generated automatically

### Using the Generated Configuration

Once `dbconfig.php` is generated, you can include it in your application:

```php
<?php
require_once 'dbconfig.php';

// The following variables are now available:
// $db_host, $db_port, $db_user, $db_password, $db_name
// $local_picture_dir, $web_picture_dir
// $conn (database connection object)

// Example usage
if ($conn) {
    $result = mysqli_query($conn, "SELECT * FROM songlist LIMIT 1");
    // ... your code here
}
?>
```

## Configuration Details

### SAM Broadcaster XML Structure

The system reads the following elements from SAM Broadcaster's XML:

```xml
<SAMBC>
  <Database>
    <Host>localhost</Host>
    <Port>3306</Port>
    <Username>root</Username>
    <Password>password</Password>
    <Database>SAMDB</Database>
  </Database>
  <LocalPictureDir>C:\Pictures\AlbumArt</LocalPictureDir>
  <WebPictureDir>https://example.com/pictures</WebPictureDir>
</SAMBC>
```

### Generated dbconfig.php Structure

The generated file contains:

```php
<?php
// Database connection settings
$db_host = 'localhost';
$db_port = 3306;
$db_user = 'root';
$db_password = 'password';
$db_name = 'SAMDB';

// Picture directory settings
$local_picture_dir = 'C:\\Pictures\\AlbumArt';
$web_picture_dir = 'https://example.com/pictures';

// Database connection with error handling
$conn = null;
try {
    $conn = mysqli_connect($db_host, $db_user, $db_password, $db_name, $db_port);
    // ... error handling
} catch (Exception $e) {
    // ... exception handling
}
?>
```

## Error Handling

The system provides comprehensive error handling:

- **XML File Not Found**: Clear error message with suggestions
- **XML Parsing Errors**: Detailed error reporting
- **Database Connection Failures**: Connection testing with helpful error messages
- **File Write Errors**: Validation of file permissions and write access

## Security Features

- **Input Validation**: All XML data is validated before use
- **SQL Injection Prevention**: Proper escaping of database credentials
- **Error Logging**: Sensitive information is logged securely
- **File Permissions**: Validation of file system access

## Requirements

- PHP 7.4 or higher
- MySQL/MariaDB database
- Required PHP extensions: mysqli, simplexml
- SAM Broadcaster installation (for XML configuration)
- Web server (for web-based setup)

## Troubleshooting

### Common Issues

1. **XML File Not Found**
   - Ensure SAM Broadcaster is installed
   - Check the default XML path: `C:\Users\jimmc\AppData\Local\SpacialAudio\SAMBC\SAMBC.core.xml`
   - Use custom path if SAM Broadcaster is installed elsewhere

2. **Database Connection Failed**
   - Verify MySQL server is running
   - Check database credentials in SAM Broadcaster
   - Ensure database exists: `CREATE DATABASE SAMDB;`
   - Verify port number (default: 3306)

3. **File Write Permission Error**
   - Ensure web server has write permissions to the directory
   - Check file system permissions
   - Verify disk space is available

### Debugging

- Check error logs for detailed information
- Use the web interface for step-by-step debugging
- Verify XML file structure matches expected format

## Integration with Main Application

To integrate with the main StationControl application:

1. Generate `dbconfig.php` using this system
2. Replace the existing `config.php` include with `dbconfig.php`
3. Update main application files to use the new configuration variables

## Benefits of OOP Approach

1. **Maintainability**: Clean separation of concerns
2. **Reusability**: Classes can be used in other projects
3. **Testability**: Each component can be unit tested
4. **Extensibility**: Easy to add new features
5. **Error Handling**: Comprehensive error management
6. **Documentation**: Self-documenting code structure

## Future Enhancements

- Support for multiple database types (PostgreSQL, SQLite)
- Configuration encryption for sensitive data
- Backup and restore functionality
- Configuration validation rules
- API endpoints for external integration
- Configuration versioning and migration

---

**Author:** Jim McElhiney  
**Company:** Radio Metaverse / StationAdmin  
**Website:** StationAdmin.Com 