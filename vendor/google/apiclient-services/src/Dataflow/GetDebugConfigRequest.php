<?php


namespace Google\Service\Dataflow;

class GetDebugConfigRequest extends \Google\Model
{
  
  public $componentId;
  
  public $location;
  
  public $workerId;

  
  public function setComponentId($componentId)
  {
    $this->componentId = $componentId;
  }
  
  public function getComponentId()
  {
    return $this->componentId;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(GetDebugConfigRequest::class, 'Google_Service_Dataflow_GetDebugConfigRequest');
