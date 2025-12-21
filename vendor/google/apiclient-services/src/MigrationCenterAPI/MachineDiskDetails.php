<?php


namespace Google\Service\MigrationCenterAPI;

class MachineDiskDetails extends \Google\Model
{
  protected $disksType = DiskEntryList::class;
  protected $disksDataType = '';
  
  public $totalCapacityBytes;
  
  public $totalFreeBytes;

  
  public function setDisks(DiskEntryList $disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setTotalCapacityBytes($totalCapacityBytes)
  {
    $this->totalCapacityBytes = $totalCapacityBytes;
  }
  
  public function getTotalCapacityBytes()
  {
    return $this->totalCapacityBytes;
  }
  
  public function setTotalFreeBytes($totalFreeBytes)
  {
    $this->totalFreeBytes = $totalFreeBytes;
  }
  
  public function getTotalFreeBytes()
  {
    return $this->totalFreeBytes;
  }
}


class_alias(MachineDiskDetails::class, 'Google_Service_MigrationCenterAPI_MachineDiskDetails');
