<?php


namespace Google\Service\DatabaseMigrationService;

class OracleAsmConfig extends \Google\Model
{
  
  public $asmService;
  
  public $hostname;
  
  public $password;
  
  public $passwordSet;
  
  public $port;
  protected $sslType = SslConfig::class;
  protected $sslDataType = '';
  
  public $username;

  
  public function setAsmService($asmService)
  {
    $this->asmService = $asmService;
  }
  
  public function getAsmService()
  {
    return $this->asmService;
  }
  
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


class_alias(OracleAsmConfig::class, 'Google_Service_DatabaseMigrationService_OracleAsmConfig');
