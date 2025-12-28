<?php


namespace Google\Service\NetworkServices;

class ServiceLbPolicyFailoverConfig extends \Google\Model
{
  
  public $failoverHealthThreshold;

  
  public function setFailoverHealthThreshold($failoverHealthThreshold)
  {
    $this->failoverHealthThreshold = $failoverHealthThreshold;
  }
  
  public function getFailoverHealthThreshold()
  {
    return $this->failoverHealthThreshold;
  }
}


class_alias(ServiceLbPolicyFailoverConfig::class, 'Google_Service_NetworkServices_ServiceLbPolicyFailoverConfig');
