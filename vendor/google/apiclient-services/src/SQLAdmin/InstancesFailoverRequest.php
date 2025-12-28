<?php


namespace Google\Service\SQLAdmin;

class InstancesFailoverRequest extends \Google\Model
{
  protected $failoverContextType = FailoverContext::class;
  protected $failoverContextDataType = '';

  
  public function setFailoverContext(FailoverContext $failoverContext)
  {
    $this->failoverContext = $failoverContext;
  }
  
  public function getFailoverContext()
  {
    return $this->failoverContext;
  }
}


class_alias(InstancesFailoverRequest::class, 'Google_Service_SQLAdmin_InstancesFailoverRequest');
