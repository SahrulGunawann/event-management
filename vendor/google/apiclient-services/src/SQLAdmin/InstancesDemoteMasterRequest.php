<?php


namespace Google\Service\SQLAdmin;

class InstancesDemoteMasterRequest extends \Google\Model
{
  protected $demoteMasterContextType = DemoteMasterContext::class;
  protected $demoteMasterContextDataType = '';

  
  public function setDemoteMasterContext(DemoteMasterContext $demoteMasterContext)
  {
    $this->demoteMasterContext = $demoteMasterContext;
  }
  
  public function getDemoteMasterContext()
  {
    return $this->demoteMasterContext;
  }
}


class_alias(InstancesDemoteMasterRequest::class, 'Google_Service_SQLAdmin_InstancesDemoteMasterRequest');
