<?php


namespace Google\Service\GKEHub;

class PolicyControllerResourceRequirements extends \Google\Model
{
  protected $limitsType = PolicyControllerResourceList::class;
  protected $limitsDataType = '';
  protected $requestsType = PolicyControllerResourceList::class;
  protected $requestsDataType = '';

  
  public function setLimits(PolicyControllerResourceList $limits)
  {
    $this->limits = $limits;
  }
  
  public function getLimits()
  {
    return $this->limits;
  }
  
  public function setRequests(PolicyControllerResourceList $requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(PolicyControllerResourceRequirements::class, 'Google_Service_GKEHub_PolicyControllerResourceRequirements');
