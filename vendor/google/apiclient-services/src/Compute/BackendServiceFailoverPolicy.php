<?php


namespace Google\Service\Compute;

class BackendServiceFailoverPolicy extends \Google\Model
{
  
  public $disableConnectionDrainOnFailover;
  
  public $dropTrafficIfUnhealthy;
  
  public $failoverRatio;

  
  public function setDisableConnectionDrainOnFailover($disableConnectionDrainOnFailover)
  {
    $this->disableConnectionDrainOnFailover = $disableConnectionDrainOnFailover;
  }
  
  public function getDisableConnectionDrainOnFailover()
  {
    return $this->disableConnectionDrainOnFailover;
  }
  
  public function setDropTrafficIfUnhealthy($dropTrafficIfUnhealthy)
  {
    $this->dropTrafficIfUnhealthy = $dropTrafficIfUnhealthy;
  }
  
  public function getDropTrafficIfUnhealthy()
  {
    return $this->dropTrafficIfUnhealthy;
  }
  
  public function setFailoverRatio($failoverRatio)
  {
    $this->failoverRatio = $failoverRatio;
  }
  
  public function getFailoverRatio()
  {
    return $this->failoverRatio;
  }
}


class_alias(BackendServiceFailoverPolicy::class, 'Google_Service_Compute_BackendServiceFailoverPolicy');
