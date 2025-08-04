<?php
/**
 * DB Credentials Fetch & Store - Index
 * Provides navigation to the different tools and setup options
 * 
 * @author Jim McElhiney
 * @company Radio Metaverse / StationAdmin
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB Credentials Fetch & Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
        }
        .tool-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .tool-section h3 {
            margin-top: 0;
            color: #495057;
        }
        .btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-info {
            background-color: #17a2b8;
        }
        .description {
            margin-bottom: 15px;
            color: #6c757d;
        }
        .features {
            background-color: #e8f4fd;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .features h4 {
            margin-top: 0;
            color: #0c5460;
        }
        .features ul {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DB Credentials Fetch & Store</h1>
            <p>PHP Object-Oriented DB fetch and store credentials for SAM Broadcaster</p>
        </div>

        <div class="tool-section">
            <h3>🛠️ Web-Based Setup</h3>
            <div class="description">
                User-friendly web interface for configuring your database connection by reading SAM Broadcaster's XML configuration file.
            </div>
            <a href="setup.php" class="btn btn-success">Launch Web Setup</a>
            <p><small>Recommended for most users</small></p>
        </div>

        <div class="tool-section">
            <h3>📖 Documentation</h3>
            <div class="description">
                Comprehensive documentation covering installation, usage, troubleshooting, and integration with the main application.
            </div>
            <a href="README.md" class="btn">View Documentation</a>
            <p><small>Complete guide and reference</small></p>
        </div>

        <div class="features">
            <h4>Key Features</h4>
            <ul>
                <li><strong>XML Configuration Reading:</strong> Automatically extracts database credentials from SAM Broadcaster</li>
                <li><strong>dbconfig.php Generation:</strong> Creates clean, standalone configuration files</li>
                <li><strong>Web Interface:</strong> User-friendly setup page with form validation</li>
                <li><strong>Error Handling:</strong> Comprehensive validation and error reporting</li>
                <li><strong>Security:</strong> Proper input validation and SQL injection prevention</li>
                <li><strong>Flexibility:</strong> Support for custom XML file paths</li>
            </ul>
        </div>

        <hr style="margin: 30px 0;">

        <h3>Quick Start</h3>
        <ol>
            <li><strong>Web Setup:</strong> Click "Launch Web Setup" above for the easiest configuration</li>
            <li><strong>Integration:</strong> Include the generated dbconfig.php in your main application</li>
        </ol>

        <div style="background-color: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 4px; margin-top: 20px;">
            <strong>Note:</strong> This OOP version provides a clean, maintainable approach to configuration management. 
            It reads SAM Broadcaster's XML configuration and generates a dbconfig.php file that can be easily integrated 
            with your existing StationControl application.
        </div>
    </div>
</body>
</html> 