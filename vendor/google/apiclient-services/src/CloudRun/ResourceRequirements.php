<?php


namespace Google\Service\CloudRun;

class ResourceRequirements extends \Google\Model
{
  
  public $limits;
  
  public $requests;

  
  public function setLimits($limits)
  {
    $this->limits = $limits;
  }
  
  public function getLimits()
  {
    return $this->limits;
  }
  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(ResourceRequirements::class, 'Google_Service_CloudRun_ResourceRequirements');
