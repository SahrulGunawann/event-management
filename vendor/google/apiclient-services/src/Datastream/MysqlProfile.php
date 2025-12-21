<?php


namespace Google\Service\Datastream;

class MysqlProfile extends \Google\Model
{
  
  public $hostname;
  
  public $password;
  
  public $port;
  
  public $secretManagerStoredPassword;
  protected $sslConfigType = MysqlSslConfig::class;
  protected $sslConfigDataType = '';
  
  public $username;

  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setSecretManagerStoredPassword($secretManagerStoredPassword)
  {
    $this->secretManagerStoredPassword = $secretManagerStoredPassword;
  }
  
  public function getSecretManagerStoredPassword()
  {
    return $this->secretManagerStoredPassword;
  }
  
  public function setSslConfig(MysqlSslConfig $sslConfig)
  {
    $this->sslConfig = $sslConfig;
  }
  
  public function getSslConfig()
  {
    return $this->sslConfig;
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


class_alias(MysqlProfile::class, 'Google_Service_Datastream_MysqlProfile');
