<?php


namespace Google\Service\DatabaseMigrationService;

class MySqlConnectionProfile extends \Google\Model
{
  
  public $cloudSqlId;
  
  public $host;
  
  public $password;
  
  public $passwordSet;
  
  public $port;
  protected $sslType = SslConfig::class;
  protected $sslDataType = '';
  
  public $username;

  
  public function setCloudSqlId($cloudSqlId)
  {
    $this->cloudSqlId = $cloudSqlId;
  }
  
  public function getCloudSqlId()
  {
    return $this->cloudSqlId;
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
  
  public function setSsl(SslConfig $ssl)
  {
    $this->ssl = $ssl;
  }
  
  public function getSsl()
  {
    return $this->ssl;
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


class_alias(MySqlConnectionProfile::class, 'Google_Service_DatabaseMigrationService_MySqlConnectionProfile');
