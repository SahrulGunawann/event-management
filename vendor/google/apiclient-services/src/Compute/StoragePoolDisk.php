<?php


namespace Google\Service\Compute;

class StoragePoolDisk extends \Google\Collection
{
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_READY = 'READY';
  
  public const STATUS_RESTORING = 'RESTORING';
  
  public const STATUS_UNAVAILABLE = 'UNAVAILABLE';
  protected $collection_key = 'resourcePolicies';
  
  public $attachedInstances;
  
  public $creationTimestamp;
  
  public $disk;
  
  public $name;
  
  public $provisionedIops;
  
  public $provisionedThroughput;
  
  public $resourcePolicies;
  
  public $sizeGb;
  
  public $status;
  
  public $type;
  
  public $usedBytes;

  
  public function setAttachedInstances($attachedInstances)
  {
    $this->attachedInstances = $attachedInstances;
  }
  
  public function getAttachedInstances()
  {
    return $this->attachedInstances;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvisionedIops($provisionedIops)
  {
    $this->provisionedIops = $provisionedIops;
  }
  
  public function getProvisionedIops()
  {
    return $this->provisionedIops;
  }
  
  public function setProvisionedThroughput($provisionedThroughput)
  {
    $this->provisionedThroughput = $provisionedThroughput;
  }
  
  public function getProvisionedThroughput()
  {
    return $this->provisionedThroughput;
  }
  
  public function setResourcePolicies($resourcePolicies)
  {
    $this->resourcePolicies = $resourcePolicies;
  }
  
  public function getResourcePolicies()
  {
    return $this->resourcePolicies;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUsedBytes($usedBytes)
  {
    $this->usedBytes = $usedBytes;
  }
  
  public function getUsedBytes()
  {
    return $this->usedBytes;
  }
}


class_alias(StoragePoolDisk::class, 'Google_Service_Compute_StoragePoolDisk');
