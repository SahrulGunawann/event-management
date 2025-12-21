<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1NaturalLanguageQueryUnderstandingConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_DISABLED = 'DISABLED';
  
  public const MODE_ENABLED = 'ENABLED';
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(GoogleCloudDiscoveryengineV1NaturalLanguageQueryUnderstandingConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1NaturalLanguageQueryUnderstandingConfig');
