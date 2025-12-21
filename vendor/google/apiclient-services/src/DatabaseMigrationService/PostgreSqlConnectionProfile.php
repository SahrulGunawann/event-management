<?php


namespace Google\Service\DatabaseMigrationService;

class PostgreSqlConnectionProfile extends \Google\Model
{
  public const NETWORK_ARCHITECTURE_NETWORK_ARCHITECTURE_UNSPECIFIED = 'NETWORK_ARCHITECTURE_UNSPECIFIED';
  
  public const NETWORK_ARCHITECTURE_NETWORK_ARCHITECTURE_OLD_CSQL_PRODUCER = 'NETWORK_ARCHITECTURE_OLD_CSQL_PRODUCER';
  
  public const NETWORK_ARCHITECTURE_NETWORK_ARCHITECTURE_NEW_CSQL_PRODUCER = 'NETWORK_ARCHITECTURE_NEW_CSQL_PRODUCER';
  
  public $alloydbClusterId;
  
  public $cloudSqlId;
  
  public $database;
  
  public $host;
  
  public $networkArchitecture;
  
  public $password;
  
  public $passwordSet;
  
  public $port;
  protected $privateServiceConnectConnectivityType = PrivateServiceConnectConnectivity::class;
  protected $privateServiceConnectConnectivityDataType = '';
  protected $sslType = SslConfig::class;
  protected $sslDataType = '';
  protected $staticIpConnectivityType = StaticIpConnectivity::class;
  protected $staticIpConnectivityDataType = '';
  
  public $username;

  
  public function setAlloydbClusterId($alloydbClusterId)
  {
    $this->alloydbClusterId = $alloydbClusterId;
  }
  
  public function getAlloydbClusterId()
  {
    return $this->alloydbClusterId;
  }
  
  public function setCloudSqlId($cloudSqlId)
  {
    $this->cloudSqlId = $cloudSqlId;
  }
  
  public function getCloudSqlId()
  {
    return $this->cloudSqlId;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setNetworkArchitecture($networkArchitecture)
  {
    $this->networkArchitecture = $networkArchitecture;
  }
  
  public function getNetworkArchitecture()
  {
    return $this->networkArchitecture;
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


class_alias(PostgreSqlConnectionProfile::class, 'Google_Service_DatabaseMigrationService_PostgreSqlConnectionProfile');
