<?php


namespace Google\Service\MigrationCenterAPI;

class VirtualMachineDiskDetails extends \Google\Model
{
  protected $disksType = DiskEntryList::class;
  protected $disksDataType = '';
  
  public $hddTotalCapacityBytes;
  
  public $hddTotalFreeBytes;
  
  public $lsblkJson;

  
  public function setDisks(DiskEntryList $disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setHddTotalCapacityBytes($hddTotalCapacityBytes)
  {
    $this->hddTotalCapacityBytes = $hddTotalCapacityBytes;
  }
  
  public function getHddTotalCapacityBytes()
  {
    return $this->hddTotalCapacityBytes;
  }
  
  public function setHddTotalFreeBytes($hddTotalFreeBytes)
  {
    $this->hddTotalFreeBytes = $hddTotalFreeBytes;
  }
  
  public function getHddTotalFreeBytes()
  {
    return $this->hddTotalFreeBytes;
  }
  
  public function setLsblkJson($lsblkJson)
  {
    $this->lsblkJson = $lsblkJson;
  }
  
  public function getLsblkJson()
  {
    return $this->lsblkJson;
  }
}


class_alias(VirtualMachineDiskDetails::class, 'Google_Service_MigrationCenterAPI_VirtualMachineDiskDetails');
