<?php


namespace Google\Service\CloudWorkstations;

class GceRegionalPersistentDisk extends \Google\Model
{
  
  public const RECLAIM_POLICY_RECLAIM_POLICY_UNSPECIFIED = 'RECLAIM_POLICY_UNSPECIFIED';
  
  public const RECLAIM_POLICY_DELETE = 'DELETE';
  
  public const RECLAIM_POLICY_RETAIN = 'RETAIN';
  
  public $diskType;
  
  public $fsType;
  
  public $reclaimPolicy;
  
  public $sizeGb;
  
  public $sourceSnapshot;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setFsType($fsType)
  {
    $this->fsType = $fsType;
  }
  
  public function getFsType()
  {
    return $this->fsType;
  }
  
  public function setReclaimPolicy($reclaimPolicy)
  {
    $this->reclaimPolicy = $reclaimPolicy;
  }
  
  public function getReclaimPolicy()
  {
    return $this->reclaimPolicy;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
}


class_alias(GceRegionalPersistentDisk::class, 'Google_Service_CloudWorkstations_GceRegionalPersistentDisk');
