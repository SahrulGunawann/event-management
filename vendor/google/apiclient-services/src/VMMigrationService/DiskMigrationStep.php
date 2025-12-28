<?php


namespace Google\Service\VMMigrationService;

class DiskMigrationStep extends \Google\Model
{
  protected $copyingSourceDiskSnapshotType = CopyingSourceDiskSnapshotStep::class;
  protected $copyingSourceDiskSnapshotDataType = '';
  protected $creatingSourceDiskSnapshotType = CreatingSourceDiskSnapshotStep::class;
  protected $creatingSourceDiskSnapshotDataType = '';
  
  public $endTime;
  protected $provisioningTargetDiskType = ProvisioningTargetDiskStep::class;
  protected $provisioningTargetDiskDataType = '';
  
  public $startTime;

  
  public function setCopyingSourceDiskSnapshot(CopyingSourceDiskSnapshotStep $copyingSourceDiskSnapshot)
  {
    $this->copyingSourceDiskSnapshot = $copyingSourceDiskSnapshot;
  }
  
  public function getCopyingSourceDiskSnapshot()
  {
    return $this->copyingSourceDiskSnapshot;
  }
  
  public function setCreatingSourceDiskSnapshot(CreatingSourceDiskSnapshotStep $creatingSourceDiskSnapshot)
  {
    $this->creatingSourceDiskSnapshot = $creatingSourceDiskSnapshot;
  }
  
  public function getCreatingSourceDiskSnapshot()
  {
    return $this->creatingSourceDiskSnapshot;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setProvisioningTargetDisk(ProvisioningTargetDiskStep $provisioningTargetDisk)
  {
    $this->provisioningTargetDisk = $provisioningTargetDisk;
  }
  
  public function getProvisioningTargetDisk()
  {
    return $this->provisioningTargetDisk;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(DiskMigrationStep::class, 'Google_Service_VMMigrationService_DiskMigrationStep');
