<?php
/**
 * XML Configuration Manager for StationControl
 * Reads SAM Broadcaster XML configuration and generates dbconfig.php
 * 
 * @author Jim McElhiney
 * @company Radio Metaverse / StationAdmin
 * @website StationAdmin.Com
 */

class XmlConfigManager {
    private $xmlPath;
    private $dbConfigPath;
    private $config = [];
    private $errors = [];
    
    public function __construct($xmlPath = null, $dbConfigPath = null) {
        $this->xmlPath = $xmlPath ?: "C:\\Users\\jimmc\\AppData\\Local\\SpacialAudio\\SAMBC\\SAMBC.core.xml";
        $this->dbConfigPath = $dbConfigPath ?: "dbconfig.php";
    }
    
    /**
     * Get the XML file path
     */
    public function getXmlPath() {
        return $this->xmlPath;
    }
    
    /**
     * Set the XML file path
     */
    public function setXmlPath($path) {
        $this->xmlPath = $path;
    }
    
    /**
     * Check if XML file exists and is readable
     */
    public function xmlFileExists() {
        return file_exists($this->xmlPath) && is_readable($this->xmlPath);
    }
    
    /**
     * Load configuration from XML file
     */
    public function loadFromXml() {
        if (!$this->xmlFileExists()) {
            $this->errors[] = "XML file not found or not readable: " . $this->xmlPath;
            return false;
        }
        
        $xml = simplexml_load_file($this->xmlPath);
        if ($xml === false) {
            $this->errors[] = "Failed to parse XML file: " . $this->xmlPath;
            return false;
        }
        
        $this->config = $this->parseXml($xml);
        return true;
    }
    
    /**
     * Parse XML to extract configuration values
     */
    private function parseXml($xml) {
        $values = [];
        
        // Get all child elements of the Database parent node
        $database_node = $xml->xpath('//Database')[0];
        if ($database_node) {
            foreach ($database_node->children() as $child) {
                $name = $child->getName();
                $value = (string)$child;
                
                switch ($name) {
                    case 'Host':
                        // Check if host contains port (e.g., localhost:3307)
                        if (strpos($value, ':') !== false) {
                            $parts = explode(':', $value, 2);
                            $values['host'] = $parts[0];
                            $values['port'] = $parts[1];
                        } else {
                            $values['host'] = $value;
                        }
                        break;
                    case 'Port':
                        $values['port'] = $value;
                        break;
                    case 'Username':
                        $values['username'] = $value;
                        break;
                    case 'Password':
                        $values['password'] = $value;
                        break;
                    case 'Database':
                        $values['database'] = $value;
                        break;
                }
            }
        }

        // Handle picture directories
        $local_picture = $xml->xpath('//LocalPictureDir');
        $web_picture = $xml->xpath('//WebPictureDir');

        $values['local_picture_dir'] = !empty($local_picture) ? (string)$local_picture[0] : '';
        $values['web_picture_dir'] = !empty($web_picture) ? (string)$web_picture[0] : '';

        return $values;
    }
    
    /**
     * Get the current configuration
     */
    public function getConfig() {
        return $this->config;
    }
    
    /**
     * Get configuration errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Test database connection with current configuration
     */
    public function testDatabaseConnection() {
        if (empty($this->config['host']) || empty($this->config['username']) || empty($this->config['database'])) {
            $this->errors[] = "Incomplete database configuration";
            return false;
        }
        
        try {
            $mysqli = new mysqli(
                $this->config['host'],
                $this->config['username'],
                $this->config['password'],
                $this->config['database'],
                intval($this->config['port'] ?? 3306)
            );

            if ($mysqli->connect_errno) {
                $this->errors[] = 'Database connection error: ' . $mysqli->connect_error;
                return false;
            }

            $mysqli->close();
            return true;
        } catch (Exception $e) {
            $this->errors[] = 'Database connection exception: ' . $e->getMessage();
            return false;
        }
    }
    
    /**
     * Generate dbconfig.php file from current configuration
     */
    public function generateDbConfig() {
        if (empty($this->config)) {
            $this->errors[] = "No configuration available. Load XML first.";
            return false;
        }
        
        $content = $this->generateDbConfigContent();
        
        $result = file_put_contents($this->dbConfigPath, $content);
        if ($result === false) {
            $this->errors[] = "Failed to write dbconfig.php file";
            return false;
        }
        
        return true;
    }
    
    /**
     * Get the generated dbconfig.php content (public method for testing)
     */
    public function getGeneratedConfigContent() {
        if (empty($this->config)) {
            return "// No configuration available. Load XML first.";
        }
        
        return $this->generateDbConfigContent();
    }
    
    /**
     * Generate the content for dbconfig.php
     */
    private function generateDbConfigContent() {
        $host = $this->config['host'] ?? 'localhost';
        $port = $this->config['port'] ?? 3306;
        $username = $this->config['username'] ?? 'root';
        $password = $this->config['password'] ?? '';
        $database = $this->config['database'] ?? 'SAMDB';
        $local_picture_dir = $this->config['local_picture_dir'] ?? '';
        $web_picture_dir = $this->config['web_picture_dir'] ?? '';
        
        $content = "<?php\n";
        $content .= "/**\n";
        $content .= " * Database Configuration File\n";
        $content .= " * Generated from SAM Broadcaster XML configuration\n";
        $content .= " * Generated on: " . date('Y-m-d H:i:s') . "\n";
        $content .= " */\n\n";
        
        $content .= "// Database connection settings\n";
        $content .= "\$db_host = '" . addslashes($host) . "';\n";
        $content .= "\$db_port = " . intval($port) . ";\n";
        $content .= "\$db_user = '" . addslashes($username) . "';\n";
        $content .= "\$db_password = '" . addslashes($password) . "';\n";
        $content .= "\$db_name = '" . addslashes($database) . "';\n\n";
        
        $content .= "// Picture directory settings\n";
        $content .= "\$local_picture_dir = '" . addslashes($local_picture_dir) . "';\n";
        $content .= "\$web_picture_dir = '" . addslashes($web_picture_dir) . "';\n\n";
        
        $content .= "// Initialize database connection\n";
        $content .= "\$conn = null;\n\n";
        
        $content .= "// Create database connection with error handling\n";
        $content .= "try {\n";
        $content .= "    \$conn = mysqli_connect(\$db_host, \$db_user, \$db_password, \$db_name, \$db_port);\n";
        $content .= "    if (mysqli_connect_errno()) {\n";
        $content .= "        \$error_msg = \"Failed to connect to MySQL: \" . mysqli_connect_error();\n";
        $content .= "        error_log(\$error_msg);\n";
        $content .= "        echo \"<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; margin: 20px; border-radius: 4px;'>\";\n";
        $content .= "        echo \"<h3>Database Connection Error</h3>\";\n";
        $content .= "        echo \"<p>\$error_msg</p>\";\n";
        $content .= "        echo \"<p><strong>Solution:</strong> <a href='setup.php' style='color: #721c24; font-weight: bold;'>Click here to configure your database connection</a></p>\";\n";
        $content .= "        echo \"</div>\";\n";
        $content .= "    }\n";
        $content .= "} catch (Exception \$e) {\n";
        $content .= "    error_log(\"Database connection exception: \" . \$e->getMessage());\n";
        $content .= "    echo \"<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; margin: 20px; border-radius: 4px;'>\";\n";
        $content .= "    echo \"<h3>Database Connection Error</h3>\";\n";
        $content .= "    echo \"<p>Exception: \" . htmlspecialchars(\$e->getMessage()) . \"</p>\";\n";
        $content .= "    echo \"<p><strong>Solution:</strong> <a href='setup.php' style='color: #721c24; font-weight: bold;'>Click here to configure your database connection</a></p>\";\n";
        $content .= "    echo \"</div>\";\n";
        $content .= "}\n\n";
        
        $content .= "?>";
        
        return $content;
    }
    
    /**
     * Get a summary of the configuration
     */
    public function getConfigSummary() {
        $summary = [];
        $summary['xml_file'] = $this->xmlPath;
        $summary['xml_exists'] = $this->xmlFileExists();
        $summary['config_loaded'] = !empty($this->config);
        $summary['database_config'] = [
            'host' => $this->config['host'] ?? 'Not set',
            'port' => $this->config['port'] ?? '3306',
            'username' => $this->config['username'] ?? 'Not set',
            'database' => $this->config['database'] ?? 'Not set',
            'password_set' => !empty($this->config['password'])
        ];
        $summary['picture_directories'] = [
            'local' => $this->config['local_picture_dir'] ?? 'Not set',
            'web' => $this->config['web_picture_dir'] ?? 'Not set'
        ];
        $summary['errors'] = $this->errors;
        
        return $summary;
    }
}
?> 