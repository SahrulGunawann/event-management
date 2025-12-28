<?php


namespace Google\Service\Container;

class UpgradeEvent extends \Google\Model
{
  
  public const RESOURCE_TYPE_UPGRADE_RESOURCE_TYPE_UNSPECIFIED = 'UPGRADE_RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_MASTER = 'MASTER';
  
  public const RESOURCE_TYPE_NODE_POOL = 'NODE_POOL';
  
  public $currentVersion;
  
  public $operation;
  
  public $operationStartTime;
  
  public $resource;
  
  public $resourceType;
  
  public $targetVersion;

  
  public function setCurrentVersion($currentVersion)
  {
    $this->currentVersion = $currentVersion;
  }
  
  public function getCurrentVersion()
  {
    return $this->currentVersion;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setOperationStartTime($operationStartTime)
  {
    $this->operationStartTime = $operationStartTime;
  }
  
  public function getOperationStartTime()
  {
    return $this->operationStartTime;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
}


class_alias(UpgradeEvent::class, 'Google_Service_Container_UpgradeEvent');
