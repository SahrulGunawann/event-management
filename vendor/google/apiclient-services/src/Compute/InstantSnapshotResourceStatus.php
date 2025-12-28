<?php


namespace Google\Service\Compute;

class InstantSnapshotResourceStatus extends \Google\Model
{
  
  public $storageSizeBytes;

  
  public function setStorageSizeBytes($storageSizeBytes)
  {
    $this->storageSizeBytes = $storageSizeBytes;
  }
  
  public function getStorageSizeBytes()
  {
    return $this->storageSizeBytes;
  }
}


class_alias(InstantSnapshotResourceStatus::class, 'Google_Service_Compute_InstantSnapshotResourceStatus');
