<?php


namespace Google\Service\SecurityCommandCenter;

class ListDescendantSecurityHealthAnalyticsCustomModulesResponse extends \Google\Collection
{
  protected $collection_key = 'securityHealthAnalyticsCustomModules';
  
  public $nextPageToken;
  protected $securityHealthAnalyticsCustomModulesType = GoogleCloudSecuritycenterV1SecurityHealthAnalyticsCustomModule::class;
  protected $securityHealthAnalyticsCustomModulesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityHealthAnalyticsCustomModules($securityHealthAnalyticsCustomModules)
  {
    $this->securityHealthAnalyticsCustomModules = $securityHealthAnalyticsCustomModules;
  }
  
  public function getSecurityHealthAnalyticsCustomModules()
  {
    return $this->securityHealthAnalyticsCustomModules;
  }
}


class_alias(ListDescendantSecurityHealthAnalyticsCustomModulesResponse::class, 'Google_Service_SecurityCommandCenter_ListDescendantSecurityHealthAnalyticsCustomModulesResponse');
