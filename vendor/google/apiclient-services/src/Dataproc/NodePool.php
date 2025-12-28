<?php


namespace Google\Service\Dataproc;

class NodePool extends \Google\Collection
{
  
  public const REPAIR_ACTION_REPAIR_ACTION_UNSPECIFIED = 'REPAIR_ACTION_UNSPECIFIED';
  
  public const REPAIR_ACTION_DELETE = 'DELETE';
  protected $collection_key = 'instanceNames';
  
  public $id;
  
  public $instanceNames;
  
  public $repairAction;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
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
}


class_alias(NodePool::class, 'Google_Service_Dataproc_NodePool');
