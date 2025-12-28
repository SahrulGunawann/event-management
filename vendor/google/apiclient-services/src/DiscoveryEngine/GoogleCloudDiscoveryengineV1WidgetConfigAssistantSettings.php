<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1WidgetConfigAssistantSettings extends \Google\Model
{
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_UNSPECIFIED = 'WEB_GROUNDING_TYPE_UNSPECIFIED';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_DISABLED = 'WEB_GROUNDING_TYPE_DISABLED';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_GOOGLE_SEARCH = 'WEB_GROUNDING_TYPE_GOOGLE_SEARCH';
  
  public const WEB_GROUNDING_TYPE_WEB_GROUNDING_TYPE_ENTERPRISE_WEB_SEARCH = 'WEB_GROUNDING_TYPE_ENTERPRISE_WEB_SEARCH';
  
  public $defaultWebGroundingToggleOff;
  
  public $disableLocationContext;
  
  public $googleSearchGroundingEnabled;
  
  public $webGroundingType;

  
  public function setDefaultWebGroundingToggleOff($defaultWebGroundingToggleOff)
  {
    $this->defaultWebGroundingToggleOff = $defaultWebGroundingToggleOff;
  }
  
  public function getDefaultWebGroundingToggleOff()
  {
    return $this->defaultWebGroundingToggleOff;
  }
  
  public function setDisableLocationContext($disableLocationContext)
  {
    $this->disableLocationContext = $disableLocationContext;
  }
  
  public function getDisableLocationContext()
  {
    return $this->disableLocationContext;
  }
  
  public function setGoogleSearchGroundingEnabled($googleSearchGroundingEnabled)
  {
    $this->googleSearchGroundingEnabled = $googleSearchGroundingEnabled;
  }
  
  public function getGoogleSearchGroundingEnabled()
  {
    return $this->googleSearchGroundingEnabled;
  }
  
  public function setWebGroundingType($webGroundingType)
  {
    $this->webGroundingType = $webGroundingType;
  }
  
  public function getWebGroundingType()
  {
    return $this->webGroundingType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1WidgetConfigAssistantSettings::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1WidgetConfigAssistantSettings');
