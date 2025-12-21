<?php


namespace Google\Service\Parallelstore;

class ReconciliationOperationMetadata extends \Google\Model
{
  
  public const EXCLUSIVE_ACTION_UNKNOWN_REPAIR_ACTION = 'UNKNOWN_REPAIR_ACTION';
  
  public const EXCLUSIVE_ACTION_DELETE = 'DELETE';
  
  public const EXCLUSIVE_ACTION_RETRY = 'RETRY';
  
  public $deleteResource;
  
  public $exclusiveAction;

  
  public function setDeleteResource($deleteResource)
  {
    $this->deleteResource = $deleteResource;
  }
  
  public function getDeleteResource()
  {
    return $this->deleteResource;
  }
  
  public function setExclusiveAction($exclusiveAction)
  {
    $this->exclusiveAction = $exclusiveAction;
  }
  
  public function getExclusiveAction()
  {
    return $this->exclusiveAction;
  }
}


class_alias(ReconciliationOperationMetadata::class, 'Google_Service_Parallelstore_ReconciliationOperationMetadata');
