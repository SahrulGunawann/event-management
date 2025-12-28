<?php


namespace Google\Service\ManagedKafka;

class GcpConfig extends \Google\Model
{
  protected $accessConfigType = AccessConfig::class;
  protected $accessConfigDataType = '';
  
  public $kmsKey;

  
  public function setAccessConfig(AccessConfig $accessConfig)
  {
    $this->accessConfig = $accessConfig;
  }
  
  public function getAccessConfig()
  {
    return $this->accessConfig;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(GcpConfig::class, 'Google_Service_ManagedKafka_GcpConfig');
