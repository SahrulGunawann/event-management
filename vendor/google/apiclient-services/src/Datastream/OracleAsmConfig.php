<?php


namespace Google\Service\Datastream;

class OracleAsmConfig extends \Google\Model
{
  
  public $asmService;
  
  public $connectionAttributes;
  
  public $hostname;
  protected $oracleSslConfigType = OracleSslConfig::class;
  protected $oracleSslConfigDataType = '';
  
  public $password;
  
  public $port;
  
  public $secretManagerStoredPassword;
  
  public $username;

  
  public function setAsmService($asmService)
  {
    $this->asmService = $asmService;
  }
  
  public function getAsmService()
  {
    return $this->asmService;
  }
  
  public function setConnectionAttributes($connectionAttributes)
  {
    $this->connectionAttributes = $connectionAttributes;
  }
  
  public function getConnectionAttributes()
  {
    return $this->connectionAttributes;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setOracleSslConfig(OracleSslConfig $oracleSslConfig)
  {
    $this->oracleSslConfig = $oracleSslConfig;
  }
  
  public function getOracleSslConfig()
  {
    return $this->oracleSslConfig;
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
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(OracleAsmConfig::class, 'Google_Service_Datastream_OracleAsmConfig');
