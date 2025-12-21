<?php


namespace Google\Service\SQLAdmin;

class OnPremisesConfiguration extends \Google\Collection
{
  
  public const SSL_OPTION_SSL_OPTION_UNSPECIFIED = 'SSL_OPTION_UNSPECIFIED';
  
  public const SSL_OPTION_DISABLE = 'DISABLE';
  
  public const SSL_OPTION_REQUIRE = 'REQUIRE';
  
  public const SSL_OPTION_VERIFY_CA = 'VERIFY_CA';
  protected $collection_key = 'selectedObjects';
  
  public $caCertificate;
  
  public $clientCertificate;
  
  public $clientKey;
  
  public $dumpFilePath;
  
  public $hostPort;
  
  public $kind;
  
  public $password;
  protected $selectedObjectsType = SelectedObjects::class;
  protected $selectedObjectsDataType = 'array';
  protected $sourceInstanceType = InstanceReference::class;
  protected $sourceInstanceDataType = '';
  
  public $sslOption;
  
  public $username;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setClientCertificate($clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setClientKey($clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setDumpFilePath($dumpFilePath)
  {
    $this->dumpFilePath = $dumpFilePath;
  }
  
  public function getDumpFilePath()
  {
    return $this->dumpFilePath;
  }
  
  public function setHostPort($hostPort)
  {
    $this->hostPort = $hostPort;
  }
  
  public function getHostPort()
  {
    return $this->hostPort;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setSelectedObjects($selectedObjects)
  {
    $this->selectedObjects = $selectedObjects;
  }
  
  public function getSelectedObjects()
  {
    return $this->selectedObjects;
  }
  
  public function setSourceInstance(InstanceReference $sourceInstance)
  {
    $this->sourceInstance = $sourceInstance;
  }
  
  public function getSourceInstance()
  {
    return $this->sourceInstance;
  }
  
  public function setSslOption($sslOption)
  {
    $this->sslOption = $sslOption;
  }
  
  public function getSslOption()
  {
    return $this->sslOption;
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


class_alias(OnPremisesConfiguration::class, 'Google_Service_SQLAdmin_OnPremisesConfiguration');
