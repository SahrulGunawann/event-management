<?php


namespace Google\Service\SecurityCommandCenter;

class ListEffectiveSecurityHealthAnalyticsCustomModulesResponse extends \Google\Collection
{
  protected $collection_key = 'effectiveSecurityHealthAnalyticsCustomModules';
  protected $effectiveSecurityHealthAnalyticsCustomModulesType = GoogleCloudSecuritycenterV1EffectiveSecurityHealthAnalyticsCustomModule::class;
  protected $effectiveSecurityHealthAnalyticsCustomModulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEffectiveSecurityHealthAnalyticsCustomModules($effectiveSecurityHealthAnalyticsCustomModules)
  {
    $this->effectiveSecurityHealthAnalyticsCustomModules = $effectiveSecurityHealthAnalyticsCustomModules;
  }
  
  public function getEffectiveSecurityHealthAnalyticsCustomModules()
  {
    return $this->effectiveSecurityHealthAnalyticsCustomModules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListEffectiveSecurityHealthAnalyticsCustomModulesResponse::class, 'Google_Service_SecurityCommandCenter_ListEffectiveSecurityHealthAnalyticsCustomModulesResponse');
