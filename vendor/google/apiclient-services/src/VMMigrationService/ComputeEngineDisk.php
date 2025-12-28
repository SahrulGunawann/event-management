<?php


namespace Google\Service\VMMigrationService;

class ComputeEngineDisk extends \Google\Collection
{
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_UNSPECIFIED = 'COMPUTE_ENGINE_DISK_TYPE_UNSPECIFIED';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_STANDARD = 'COMPUTE_ENGINE_DISK_TYPE_STANDARD';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_SSD = 'COMPUTE_ENGINE_DISK_TYPE_SSD';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_BALANCED = 'COMPUTE_ENGINE_DISK_TYPE_BALANCED';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_HYPERDISK_BALANCED = 'COMPUTE_ENGINE_DISK_TYPE_HYPERDISK_BALANCED';
  protected $collection_key = 'replicaZones';
  
  public $diskId;
  
  public $diskType;
  
  public $replicaZones;
  
  public $zone;

  
  public function setDiskId($diskId)
  {
    $this->diskId = $diskId;
  }
  
  public function getDiskId()
  {
    return $this->diskId;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setReplicaZones($replicaZones)
  {
    $this->replicaZones = $replicaZones;
  }
  
  public function getReplicaZones()
  {
    return $this->replicaZones;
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


class_alias(ComputeEngineDisk::class, 'Google_Service_VMMigrationService_ComputeEngineDisk');
