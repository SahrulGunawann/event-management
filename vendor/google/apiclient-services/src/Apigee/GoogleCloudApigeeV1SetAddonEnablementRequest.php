<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SetAddonEnablementRequest extends \Google\Model
{
  
  public $analyticsEnabled;
  
  public $apiSecurityEnabled;

  
  public function setAnalyticsEnabled($analyticsEnabled)
  {
    $this->analyticsEnabled = $analyticsEnabled;
  }
  
  public function getAnalyticsEnabled()
  {
    return $this->analyticsEnabled;
  }
  
  public function setApiSecurityEnabled($apiSecurityEnabled)
  {
    $this->apiSecurityEnabled = $apiSecurityEnabled;
  }
  
  public function getApiSecurityEnabled()
  {
    return $this->apiSecurityEnabled;
  }
}


class_alias(GoogleCloudApigeeV1SetAddonEnablementRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SetAddonEnablementRequest');
