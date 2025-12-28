<?php


namespace Google\Service\SQLAdmin;

class InstancesCloneRequest extends \Google\Model
{
  protected $cloneContextType = CloneContext::class;
  protected $cloneContextDataType = '';

  
  public function setCloneContext(CloneContext $cloneContext)
  {
    $this->cloneContext = $cloneContext;
  }
  
  public function getCloneContext()
  {
    return $this->cloneContext;
  }
}


class_alias(InstancesCloneRequest::class, 'Google_Service_SQLAdmin_InstancesCloneRequest');
