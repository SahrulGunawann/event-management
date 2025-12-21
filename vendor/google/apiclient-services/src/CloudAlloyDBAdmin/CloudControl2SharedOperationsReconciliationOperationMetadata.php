<?php


namespace Google\Service\CloudAlloyDBAdmin;

class CloudControl2SharedOperationsReconciliationOperationMetadata extends \Google\Model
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


class_alias(CloudControl2SharedOperationsReconciliationOperationMetadata::class, 'Google_Service_CloudAlloyDBAdmin_CloudControl2SharedOperationsReconciliationOperationMetadata');
