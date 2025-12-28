<?php


namespace Google\Service\VMMigrationService;

class ComputeEngineDisksTargetDefaults extends \Google\Collection
{
  protected $collection_key = 'disks';
  protected $disksType = PersistentDiskDefaults::class;
  protected $disksDataType = 'array';
  protected $disksTargetDefaultsType = DisksMigrationDisksTargetDefaults::class;
  protected $disksTargetDefaultsDataType = '';
  
  public $targetProject;
  protected $vmTargetDefaultsType = DisksMigrationVmTargetDefaults::class;
  protected $vmTargetDefaultsDataType = '';
  
  public $zone;

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setDisksTargetDefaults(DisksMigrationDisksTargetDefaults $disksTargetDefaults)
  {
    $this->disksTargetDefaults = $disksTargetDefaults;
  }
  
  public function getDisksTargetDefaults()
  {
    return $this->disksTargetDefaults;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
  
  public function setVmTargetDefaults(DisksMigrationVmTargetDefaults $vmTargetDefaults)
  {
    $this->vmTargetDefaults = $vmTargetDefaults;
  }
  
  public function getVmTargetDefaults()
  {
    return $this->vmTargetDefaults;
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


class_alias(ComputeEngineDisksTargetDefaults::class, 'Google_Service_VMMigrationService_ComputeEngineDisksTargetDefaults');
