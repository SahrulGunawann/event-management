<?php


namespace Google\Service\Compute;

class RegionInstanceGroupsListInstancesRequest extends \Google\Model
{
  
  public const INSTANCE_STATE_ALL = 'ALL';
  
  public const INSTANCE_STATE_RUNNING = 'RUNNING';
  
  public $instanceState;
  
  public $portName;

  
  public function setInstanceState($instanceState)
  {
    $this->instanceState = $instanceState;
  }
  
  public function getInstanceState()
  {
    return $this->instanceState;
  }
  
  public function setPortName($portName)
  {
    $this->portName = $portName;
  }
  
  public function getPortName()
  {
    return $this->portName;
  }
}


class_alias(RegionInstanceGroupsListInstancesRequest::class, 'Google_Service_Compute_RegionInstanceGroupsListInstancesRequest');
