<?php


namespace Google\Service\Networkconnectivity;

class ServiceConfig extends \Google\Model
{
  
  public const ELIGIBILITY_CRITERIA_ELIGIBILITY_CRITERIA_UNSPECIFIED = 'ELIGIBILITY_CRITERIA_UNSPECIFIED';
  
  public const ELIGIBILITY_CRITERIA_NETWORK_SERVICE_TIER_PREMIUM_ONLY = 'NETWORK_SERVICE_TIER_PREMIUM_ONLY';
  
  public const ELIGIBILITY_CRITERIA_NETWORK_SERVICE_TIER_STANDARD_ONLY = 'NETWORK_SERVICE_TIER_STANDARD_ONLY';
  
  public const ELIGIBILITY_CRITERIA_REQUEST_ENDPOINT_REGIONAL_ENDPOINT_ONLY = 'REQUEST_ENDPOINT_REGIONAL_ENDPOINT_ONLY';
  
  public $eligibilityCriteria;
  
  public $supportEndTime;

  
  public function setEligibilityCriteria($eligibilityCriteria)
  {
    $this->eligibilityCriteria = $eligibilityCriteria;
  }
  
  public function getEligibilityCriteria()
  {
    return $this->eligibilityCriteria;
  }
  
  public function setSupportEndTime($supportEndTime)
  {
    $this->supportEndTime = $supportEndTime;
  }
  
  public function getSupportEndTime()
  {
    return $this->supportEndTime;
  }
}


class_alias(ServiceConfig::class, 'Google_Service_Networkconnectivity_ServiceConfig');
