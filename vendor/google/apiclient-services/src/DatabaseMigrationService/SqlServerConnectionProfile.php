<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerConnectionProfile extends \Google\Model
{
  protected $backupsType = SqlServerBackups::class;
  protected $backupsDataType = '';
  
  public $cloudSqlId;
  
  public $cloudSqlProjectId;
  
  public $database;
  
  public $dbmPort;
  protected $forwardSshConnectivityType = ForwardSshTunnelConnectivity::class;
  protected $forwardSshConnectivityDataType = '';
  
  public $host;
  
  public $password;
  
  public $passwordSet;
  
  public $port;
  protected $privateConnectivityType = PrivateConnectivity::class;
  protected $privateConnectivityDataType = '';
  protected $privateServiceConnectConnectivityType = PrivateServiceConnectConnectivity::class;
  protected $privateServiceConnectConnectivityDataType = '';
  protected $sslType = SslConfig::class;
  protected $sslDataType = '';
  protected $staticIpConnectivityType = StaticIpConnectivity::class;
  protected $staticIpConnectivityDataType = '';
  
  public $username;

  
  public function setBackups(SqlServerBackups $backups)
  {
    $this->backups = $backups;
  }
  
  public function getBackups()
  {
    return $this->backups;
  }
  
  public function setCloudSqlId($cloudSqlId)
  {
    $this->cloudSqlId = $cloudSqlId;
  }
  
  public function getCloudSqlId()
  {
    return $this->cloudSqlId;
  }
  
  public function setCloudSqlProjectId($cloudSqlProjectId)
  {
    $this->cloudSqlProjectId = $cloudSqlProjectId;
  }
  
  public function getCloudSqlProjectId()
  {
    return $this->cloudSqlProjectId;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDbmPort($dbmPort)
  {
    $this->dbmPort = $dbmPort;
  }
  
  public function getDbmPort()
  {
    return $this->dbmPort;
  }
  
  public function setForwardSshConnectivity(ForwardSshTunnelConnectivity $forwardSshConnectivity)
  {
    $this->forwardSshConnectivity = $forwardSshConnectivity;
  }
  
  public function getForwardSshConnectivity()
  {
    return $this->forwardSshConnectivity;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPasswordSet($passwordSet)
  {
    $this->passwordSet = $passwordSet;
  }
  
  public function getPasswordSet()
  {
    return $this->passwordSet;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setPrivateConnectivity(PrivateConnectivity $privateConnectivity)
  {
    $this->privateConnectivity = $privateConnectivity;
  }
  
  public function getPrivateConnectivity()
  {
    return $this->privateConnectivity;
  }
  
  public function setPrivateServiceConnectConnectivity(PrivateServiceConnectConnectivity $privateServiceConnectConnectivity)
  {
    $this->privateServiceConnectConnectivity = $privateServiceConnectConnectivity;
  }
  
  public function getPrivateServiceConnectConnectivity()
  {
    return $this->privateServiceConnectConnectivity;
  }
  
  public function setSsl(SslConfig $ssl)
  {
    $this->ssl = $ssl;
  }
  
  public function getSsl()
  {
    return $this->ssl;
  }
  
  public function setStaticIpConnectivity(StaticIpConnectivity $staticIpConnectivity)
  {
    $this->staticIpConnectivity = $staticIpConnectivity;
  }
  
  public function getStaticIpConnectivity()
  {
    return $this->staticIpConnectivity;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(SqlServerConnectionProfile::class, 'Google_Service_DatabaseMigrationService_SqlServerConnectionProfile');
