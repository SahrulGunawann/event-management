<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfigAgentCreationConfig extends \Google\Model
{
  
  public $business;
  
  public $defaultLanguageCode;
  
  public $location;
  
  public $timeZone;

  
  public function setBusiness($business)
  {
    $this->business = $business;
  }
  
  public function getBusiness()
  {
    return $this->business;
  }
  
  public function setDefaultLanguageCode($defaultLanguageCode)
  {
    $this->defaultLanguageCode = $defaultLanguageCode;
  }
  
  public function getDefaultLanguageCode()
  {
    return $this->defaultLanguageCode;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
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


class_alias(GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfigAgentCreationConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEngineChatEngineConfigAgentCreationConfig');
