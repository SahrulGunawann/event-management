<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityMonitoringConditionsResponse extends \Google\Collection
{
  protected $collection_key = 'securityMonitoringConditions';
  
  public $nextPageToken;
  protected $securityMonitoringConditionsType = GoogleCloudApigeeV1SecurityMonitoringCondition::class;
  protected $securityMonitoringConditionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityMonitoringConditions($securityMonitoringConditions)
  {
    $this->securityMonitoringConditions = $securityMonitoringConditions;
  }
  
  public function getSecurityMonitoringConditions()
  {
    return $this->securityMonitoringConditions;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityMonitoringConditionsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityMonitoringConditionsResponse');
