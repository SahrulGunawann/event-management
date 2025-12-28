<?php


namespace Google\Service\DataprocMetastore;

class CloudSQLConnectionConfig extends \Google\Model
{
  
  public $hiveDatabaseName;
  
  public $instanceConnectionName;
  
  public $ipAddress;
  
  public $natSubnet;
  
  public $password;
  
  public $port;
  
  public $proxySubnet;
  
  public $username;

  
  public function setHiveDatabaseName($hiveDatabaseName)
  {
    $this->hiveDatabaseName = $hiveDatabaseName;
  }
  
  public function getHiveDatabaseName()
  {
    return $this->hiveDatabaseName;
  }
  
  public function setInstanceConnectionName($instanceConnectionName)
  {
    $this->instanceConnectionName = $instanceConnectionName;
  }
  
  public function getInstanceConnectionName()
  {
    return $this->instanceConnectionName;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setNatSubnet($natSubnet)
  {
    $this->natSubnet = $natSubnet;
  }
  
  public function getNatSubnet()
  {
    return $this->natSubnet;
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
  
  public function setProxySubnet($proxySubnet)
  {
    $this->proxySubnet = $proxySubnet;
  }
  
  public function getProxySubnet()
  {
    return $this->proxySubnet;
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


class_alias(CloudSQLConnectionConfig::class, 'Google_Service_DataprocMetastore_CloudSQLConnectionConfig');
