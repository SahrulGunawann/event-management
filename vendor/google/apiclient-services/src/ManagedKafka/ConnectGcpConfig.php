<?php


namespace Google\Service\ManagedKafka;

class ConnectGcpConfig extends \Google\Collection
{
  protected $collection_key = 'secretPaths';
  protected $accessConfigType = ConnectAccessConfig::class;
  protected $accessConfigDataType = '';
  
  public $secretPaths;

  
  public function setAccessConfig(ConnectAccessConfig $accessConfig)
  {
    $this->accessConfig = $accessConfig;
  }
  
  public function getAccessConfig()
  {
    return $this->accessConfig;
  }
  
  public function setSecretPaths($secretPaths)
  {
    $this->secretPaths = $secretPaths;
  }
  
  public function getSecretPaths()
  {
    return $this->secretPaths;
  }
}


class_alias(ConnectGcpConfig::class, 'Google_Service_ManagedKafka_ConnectGcpConfig');
