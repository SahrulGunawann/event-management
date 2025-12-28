<?php


namespace Google\Service\SQLAdmin;

class InstancesDemoteRequest extends \Google\Model
{
  protected $demoteContextType = DemoteContext::class;
  protected $demoteContextDataType = '';

  
  public function setDemoteContext(DemoteContext $demoteContext)
  {
    $this->demoteContext = $demoteContext;
  }
  
  public function getDemoteContext()
  {
    return $this->demoteContext;
  }
}


class_alias(InstancesDemoteRequest::class, 'Google_Service_SQLAdmin_InstancesDemoteRequest');
