<?php


namespace Google\Service\Compute;

class StoragePool extends \Google\Model
{
  
  public const CAPACITY_PROVISIONING_TYPE_ADVANCED = 'ADVANCED';
  
  public const CAPACITY_PROVISIONING_TYPE_STANDARD = 'STANDARD';
  public const CAPACITY_PROVISIONING_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PERFORMANCE_PROVISIONING_TYPE_ADVANCED = 'ADVANCED';
  
  public const PERFORMANCE_PROVISIONING_TYPE_STANDARD = 'STANDARD';
  public const PERFORMANCE_PROVISIONING_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_READY = 'READY';
  
  public $capacityProvisioningType;
  
  public $creationTimestamp;
  
  public $description;
  protected $exapoolProvisionedCapacityGbType = StoragePoolExapoolProvisionedCapacityGb::class;
  protected $exapoolProvisionedCapacityGbDataType = '';
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $performanceProvisioningType;
  
  public $poolProvisionedCapacityGb;
  
  public $poolProvisionedIops;
  
  public $poolProvisionedThroughput;
  protected $resourceStatusType = StoragePoolResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $state;
  protected $statusType = StoragePoolResourceStatus::class;
  protected $statusDataType = '';
  
  public $storagePoolType;
  
  public $zone;

  
  public function setCapacityProvisioningType($capacityProvisioningType)
  {
    $this->capacityProvisioningType = $capacityProvisioningType;
  }
  
  public function getCapacityProvisioningType()
  {
    return $this->capacityProvisioningType;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExapoolProvisionedCapacityGb(StoragePoolExapoolProvisionedCapacityGb $exapoolProvisionedCapacityGb)
  {
    $this->exapoolProvisionedCapacityGb = $exapoolProvisionedCapacityGb;
  }
  
  public function getExapoolProvisionedCapacityGb()
  {
    return $this->exapoolProvisionedCapacityGb;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPerformanceProvisioningType($performanceProvisioningType)
  {
    $this->performanceProvisioningType = $performanceProvisioningType;
  }
  
  public function getPerformanceProvisioningType()
  {
    return $this->performanceProvisioningType;
  }
  
  public function setPoolProvisionedCapacityGb($poolProvisionedCapacityGb)
  {
    $this->poolProvisionedCapacityGb = $poolProvisionedCapacityGb;
  }
  
  public function getPoolProvisionedCapacityGb()
  {
    return $this->poolProvisionedCapacityGb;
  }
  
  public function setPoolProvisionedIops($poolProvisionedIops)
  {
    $this->poolProvisionedIops = $poolProvisionedIops;
  }
  
  public function getPoolProvisionedIops()
  {
    return $this->poolProvisionedIops;
  }
  
  public function setPoolProvisionedThroughput($poolProvisionedThroughput)
  {
    $this->poolProvisionedThroughput = $poolProvisionedThroughput;
  }
  
  public function getPoolProvisionedThroughput()
  {
    return $this->poolProvisionedThroughput;
  }
  
  public function setResourceStatus(StoragePoolResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatus(StoragePoolResourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStoragePoolType($storagePoolType)
  {
    $this->storagePoolType = $storagePoolType;
  }
  
  public function getStoragePoolType()
  {
    return $this->storagePoolType;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(StoragePool::class, 'Google_Service_Compute_StoragePool');
