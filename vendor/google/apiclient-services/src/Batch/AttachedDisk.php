<?php


namespace Google\Service\Batch;

class AttachedDisk extends \Google\Model
{
  
  public $deviceName;
  
  public $existingDisk;
  protected $newDiskType = Disk::class;
  protected $newDiskDataType = '';

  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setExistingDisk($existingDisk)
  {
    $this->existingDisk = $existingDisk;
  }
  
  public function getExistingDisk()
  {
    return $this->existingDisk;
  }
  
  public function setNewDisk(Disk $newDisk)
  {
    $this->newDisk = $newDisk;
  }
  
  public function getNewDisk()
  {
    return $this->newDisk;
  }
}


class_alias(AttachedDisk::class, 'Google_Service_Batch_AttachedDisk');
