<?php


namespace Google\Service\Datastream;

class OracleProfile extends \Google\Model
{
  
  public $connectionAttributes;
  
  public $databaseService;
  
  public $hostname;
  protected $oracleAsmConfigType = OracleAsmConfig::class;
  protected $oracleAsmConfigDataType = '';
  protected $oracleSslConfigType = OracleSslConfig::class;
  protected $oracleSslConfigDataType = '';
  
  public $password;
  
  public $port;
  
  public $secretManagerStoredPassword;
  
  public $username;

  
  public function setConnectionAttributes($connectionAttributes)
  {
    $this->connectionAttributes = $connectionAttributes;
  }
  
  public function getConnectionAttributes()
  {
    return $this->connectionAttributes;
  }
  
  public function setDatabaseService($databaseService)
  {
    $this->databaseService = $databaseService;
  }
  
  public function getDatabaseService()
  {
    return $this->databaseService;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setOracleAsmConfig(OracleAsmConfig $oracleAsmConfig)
  {
    $this->oracleAsmConfig = $oracleAsmConfig;
  }
  
  public function getOracleAsmConfig()
  {
    return $this->oracleAsmConfig;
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


class_alias(OracleProfile::class, 'Google_Service_Datastream_OracleProfile');
