<?php


namespace Google\Service\Compute;

class SnapshotSettings extends \Google\Model
{
  protected $storageLocationType = SnapshotSettingsStorageLocationSettings::class;
  protected $storageLocationDataType = '';

  
  public function setStorageLocation(SnapshotSettingsStorageLocationSettings $storageLocation)
  {
    $this->storageLocation = $storageLocation;
  }
  
  public function getStorageLocation()
  {
    return $this->storageLocation;
  }
}


class_alias(SnapshotSettings::class, 'Google_Service_Compute_SnapshotSettings');
