<?php


namespace Google\Service\VMMigrationService;

class DiskMigrationJobTargetDetails extends \Google\Model
{
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $labels;
  protected $targetDiskType = ComputeEngineDisk::class;
  protected $targetDiskDataType = '';
  
  public $targetProject;

  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setTargetDisk(ComputeEngineDisk $targetDisk)
  {
    $this->targetDisk = $targetDisk;
  }
  
  public function getTargetDisk()
  {
    return $this->targetDisk;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
}


class_alias(DiskMigrationJobTargetDetails::class, 'Google_Service_VMMigrationService_DiskMigrationJobTargetDetails');
