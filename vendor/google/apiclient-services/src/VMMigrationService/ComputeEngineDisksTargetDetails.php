<?php


namespace Google\Service\VMMigrationService;

class ComputeEngineDisksTargetDetails extends \Google\Collection
{
  protected $collection_key = 'disks';
  protected $disksType = PersistentDisk::class;
  protected $disksDataType = 'array';
  protected $disksTargetDetailsType = DisksMigrationDisksTargetDetails::class;
  protected $disksTargetDetailsDataType = '';
  protected $vmTargetDetailsType = DisksMigrationVmTargetDetails::class;
  protected $vmTargetDetailsDataType = '';

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setDisksTargetDetails(DisksMigrationDisksTargetDetails $disksTargetDetails)
  {
    $this->disksTargetDetails = $disksTargetDetails;
  }
  
  public function getDisksTargetDetails()
  {
    return $this->disksTargetDetails;
  }
  
  public function setVmTargetDetails(DisksMigrationVmTargetDetails $vmTargetDetails)
  {
    $this->vmTargetDetails = $vmTargetDetails;
  }
  
  public function getVmTargetDetails()
  {
    return $this->vmTargetDetails;
  }
}


class_alias(ComputeEngineDisksTargetDetails::class, 'Google_Service_VMMigrationService_ComputeEngineDisksTargetDetails');
