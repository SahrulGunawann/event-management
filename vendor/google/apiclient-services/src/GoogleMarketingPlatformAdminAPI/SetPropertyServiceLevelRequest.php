<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class SetPropertyServiceLevelRequest extends \Google\Model
{
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_UNSPECIFIED = 'ANALYTICS_SERVICE_LEVEL_UNSPECIFIED';
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_STANDARD = 'ANALYTICS_SERVICE_LEVEL_STANDARD';
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_360 = 'ANALYTICS_SERVICE_LEVEL_360';
  
  public $analyticsProperty;
  
  public $serviceLevel;

  
  public function setAnalyticsProperty($analyticsProperty)
  {
    $this->analyticsProperty = $analyticsProperty;
  }
  
  public function getAnalyticsProperty()
  {
    return $this->analyticsProperty;
  }
  
  public function setServiceLevel($serviceLevel)
  {
    $this->serviceLevel = $serviceLevel;
  }
  
  public function getServiceLevel()
  {
    return $this->serviceLevel;
  }
}


class_alias(SetPropertyServiceLevelRequest::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_SetPropertyServiceLevelRequest');
