<?php


namespace Google\Service\SQLAdmin;

class InstancesAcquireSsrsLeaseRequest extends \Google\Model
{
  protected $acquireSsrsLeaseContextType = AcquireSsrsLeaseContext::class;
  protected $acquireSsrsLeaseContextDataType = '';

  
  public function setAcquireSsrsLeaseContext(AcquireSsrsLeaseContext $acquireSsrsLeaseContext)
  {
    $this->acquireSsrsLeaseContext = $acquireSsrsLeaseContext;
  }
  
  public function getAcquireSsrsLeaseContext()
  {
    return $this->acquireSsrsLeaseContext;
  }
}


class_alias(InstancesAcquireSsrsLeaseRequest::class, 'Google_Service_SQLAdmin_InstancesAcquireSsrsLeaseRequest');
