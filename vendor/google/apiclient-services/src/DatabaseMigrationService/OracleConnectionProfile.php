<?php


namespace Google\Service\DatabaseMigrationService;

class OracleConnectionProfile extends \Google\Model
{
  
  public $databaseService;
  protected $forwardSshConnectivityType = ForwardSshTunnelConnectivity::class;
  protected $forwardSshConnectivityDataType = '';
  
  public $host;
  protected $oracleAsmConfigType = OracleAsmConfig::class;
  protected $oracleAsmConfigDataType = '';
  
  public $password;
  
  public $passwordSet;
  
  public $port;
  protected $privateConnectivityType = PrivateConnectivity::class;
  protected $privateConnectivityDataType = '';
  protected $sslType = SslConfig::class;
  protected $sslDataType = '';
  protected $staticServiceIpConnectivityType = StaticServiceIpConnectivity::class;
  protected $staticServiceIpConnectivityDataType = '';
  
  public $username;

  
  public function setDatabaseService($databaseService)
  {
    $this->databaseService = $databaseService;
  }
  
  public function getDatabaseService()
  {
    return $this->databaseService;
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
  
  public function setOracleAsmConfig(OracleAsmConfig $oracleAsmConfig)
  {
    $this->oracleAsmConfig = $oracleAsmConfig;
  }
  
  public function getOracleAsmConfig()
  {
    return $this->oracleAsmConfig;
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
  
  public function setSsl(SslConfig $ssl)
  {
    $this->ssl = $ssl;
  }
  
  public function getSsl()
  {
    return $this->ssl;
  }
  
  public function setStaticServiceIpConnectivity(StaticServiceIpConnectivity $staticServiceIpConnectivity)
  {
    $this->staticServiceIpConnectivity = $staticServiceIpConnectivity;
  }
  
  public function getStaticServiceIpConnectivity()
  {
    return $this->staticServiceIpConnectivity;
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


class_alias(OracleConnectionProfile::class, 'Google_Service_DatabaseMigrationService_OracleConnectionProfile');
