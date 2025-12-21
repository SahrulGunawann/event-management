<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SingleRegionKey extends \Google\Model
{
  
  public $kmsKey;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SingleRegionKey::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SingleRegionKey');
