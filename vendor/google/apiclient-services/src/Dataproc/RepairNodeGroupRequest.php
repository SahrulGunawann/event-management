<?php


namespace Google\Service\Dataproc;

class RepairNodeGroupRequest extends \Google\Collection
{
  
  public const REPAIR_ACTION_REPAIR_ACTION_UNSPECIFIED = 'REPAIR_ACTION_UNSPECIFIED';
  
  public const REPAIR_ACTION_REPLACE = 'REPLACE';
  protected $collection_key = 'instanceNames';
  
  public $instanceNames;
  
  public $repairAction;
  
  public $requestId;

  
  public function setInstanceNames($instanceNames)
  {
    $this->instanceNames = $instanceNames;
  }
  
  public function getInstanceNames()
  {
    return $this->instanceNames;
  }
  
  public function setRepairAction($repairAction)
  {
    $this->repairAction = $repairAction;
  }
  
  public function getRepairAction()
  {
    return $this->repairAction;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RepairNodeGroupRequest::class, 'Google_Service_Dataproc_RepairNodeGroupRequest');
