<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistUserMetadata extends \Google\Model
{
  
  public $preferredLanguageCode;
  
  public $timeZone;

  
  public function setPreferredLanguageCode($preferredLanguageCode)
  {
    $this->preferredLanguageCode = $preferredLanguageCode;
  }
  
  public function getPreferredLanguageCode()
  {
    return $this->preferredLanguageCode;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistUserMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistUserMetadata');
