<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PurgeErrorConfig extends \Google\Model
{
  
  public $gcsPrefix;

  
  public function setGcsPrefix($gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
}


class_alias(GoogleCloudDiscoveryengineV1PurgeErrorConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PurgeErrorConfig');
