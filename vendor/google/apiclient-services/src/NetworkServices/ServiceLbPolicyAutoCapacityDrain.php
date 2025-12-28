<?php


namespace Google\Service\NetworkServices;

class ServiceLbPolicyAutoCapacityDrain extends \Google\Model
{
  
  public $enable;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
}


class_alias(ServiceLbPolicyAutoCapacityDrain::class, 'Google_Service_NetworkServices_ServiceLbPolicyAutoCapacityDrain');
