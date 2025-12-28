<?php


namespace Google\Service\Compute;

class InstanceGroupsListInstancesRequest extends \Google\Model
{
  
  public const INSTANCE_STATE_ALL = 'ALL';
  
  public const INSTANCE_STATE_RUNNING = 'RUNNING';
  
  public $instanceState;

  
  public function setInstanceState($instanceState)
  {
    $this->instanceState = $instanceState;
  }
  
  public function getInstanceState()
  {
    return $this->instanceState;
  }
}


class_alias(InstanceGroupsListInstancesRequest::class, 'Google_Service_Compute_InstanceGroupsListInstancesRequest');
