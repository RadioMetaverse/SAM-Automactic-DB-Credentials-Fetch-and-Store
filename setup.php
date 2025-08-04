<?php
/**
 * Setup Script for DB Credentials Fetch & Store
 * Uses XmlConfigManager to read SAM Broadcaster XML and generate dbconfig.php
 * 
 * @author Jim McElhiney
 * @company Radio Metaverse / StationAdmin
 */

require_once 'XmlConfigManager.php';

$message = '';
$error = '';
$configManager = null;
$summary = null;

// Handle form submission for custom XML path
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $xmlPath = $_POST['xml_path'] ?? '';
    
    if (!empty($xmlPath)) {
        $configManager = new XmlConfigManager($xmlPath);
    } else {
        $configManager = new XmlConfigManager();
    }
    
    // Try to load configuration from XML
    if ($configManager->loadFromXml()) {
        // Test database connection
        if ($configManager->testDatabaseConnection()) {
            // Generate dbconfig.php
            if ($configManager->generateDbConfig()) {
                $message = "✅ Configuration loaded successfully and dbconfig.php generated!";
                $summary = $configManager->getConfigSummary();
            } else {
                $error = "❌ Failed to generate dbconfig.php: " . implode(', ', $configManager->getErrors());
            }
        } else {
            $error = "❌ Database connection failed: " . implode(', ', $configManager->getErrors());
            $summary = $configManager->getConfigSummary();
        }
    } else {
        $error = "❌ Failed to load XML configuration: " . implode(', ', $configManager->getErrors());
        $summary = $configManager->getConfigSummary();
    }
} else {
    // Initialize with default path
    $configManager = new XmlConfigManager();
    $summary = $configManager->getConfigSummary();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetch & Store Credentials</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .summary {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .summary h3 {
            margin-top: 0;
            color: #495057;
        }
        .summary-item {
            margin-bottom: 10px;
        }
        .summary-label {
            font-weight: bold;
            color: #495057;
        }
        .status-ok {
            color: #28a745;
        }
        .status-error {
            color: #dc3545;
        }
        .status-warning {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Fetch & Store Credentials</h1>
        <p>This setup will read SAM Broadcaster's XML configuration and generate a dbconfig.php file.</p>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="xml_path">SAM Broadcaster XML File Path:</label>
                <input type="text" id="xml_path" name="xml_path" 
                       value="<?php echo htmlspecialchars($configManager ? $configManager->getXmlPath() : ''); ?>" 
                       placeholder="C:\Users\jimmc\AppData\Local\SpacialAudio\SAMBC\SAMBC.core.xml">
                <small>Leave empty to use the default path</small>
            </div>
            
            <button type="submit" class="btn">Load XML and Generate Config</button>
        </form>
        
        <?php if ($summary): ?>
            <div class="summary">
                <h3>Configuration Summary</h3>
                
                <div class="summary-item">
                    <span class="summary-label">XML File:</span>
                    <?php echo htmlspecialchars($summary['xml_file']); ?>
                    <span class="<?php echo $summary['xml_exists'] ? 'status-ok' : 'status-error'; ?>">
                        (<?php echo $summary['xml_exists'] ? 'Found' : 'Not found'; ?>)
                    </span>
                </div>
                
                <div class="summary-item">
                    <span class="summary-label">Configuration Loaded:</span>
                    <span class="<?php echo $summary['config_loaded'] ? 'status-ok' : 'status-error'; ?>">
                        <?php echo $summary['config_loaded'] ? 'Yes' : 'No'; ?>
                    </span>
                </div>
                
                <?php if ($summary['config_loaded']): ?>
                    <h4>Database Configuration</h4>
                    <div class="summary-item">
                        <span class="summary-label">Host:</span>
                        <?php echo htmlspecialchars($summary['database_config']['host']); ?>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Port:</span>
                        <?php echo htmlspecialchars($summary['database_config']['port']); ?>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Username:</span>
                        <?php echo htmlspecialchars($summary['database_config']['username']); ?>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Database:</span>
                        <?php echo htmlspecialchars($summary['database_config']['database']); ?>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Password:</span>
                        <span class="<?php echo $summary['database_config']['password_set'] ? 'status-ok' : 'status-warning'; ?>">
                            <?php echo $summary['database_config']['password_set'] ? 'Set' : 'Not set'; ?>
                        </span>
                    </div>
                    
                    <h4>Picture Directories</h4>
                    <div class="summary-item">
                        <span class="summary-label">Local:</span>
                        <?php echo htmlspecialchars($summary['picture_directories']['local']); ?>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Web:</span>
                        <?php echo htmlspecialchars($summary['picture_directories']['web']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($summary['errors'])): ?>
                    <h4>Errors</h4>
                    <ul>
                        <?php foreach ($summary['errors'] as $error): ?>
                            <li class="status-error"><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <hr style="margin: 30px 0;">
        
        <h3>Next Steps</h3>
        <ul>
            <li>If the configuration was loaded successfully, you can now use the generated dbconfig.php file</li>
            <li>If there were errors, check that SAM Broadcaster is installed and the XML file exists</li>
            <li>You can manually edit the XML path if SAM Broadcaster is installed in a different location</li>
            <li>Once dbconfig.php is generated, you can proceed to use the main application</li>
        </ul>
        
        <div class="alert alert-info">
            <strong>Note:</strong> This setup reads the SAM Broadcaster XML configuration file and generates a dbconfig.php file that can be included in your application. The generated file contains all the database connection settings and picture directory paths.
        </div>
    </div>
</body>
</html> 