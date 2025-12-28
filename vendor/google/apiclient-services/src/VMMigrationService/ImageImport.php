<?php


namespace Google\Service\VMMigrationService;

class ImageImport extends \Google\Collection
{
  protected $collection_key = 'recentImageImportJobs';
  
  public $cloudStorageUri;
  
  public $createTime;
  protected $diskImageTargetDefaultsType = DiskImageTargetDetails::class;
  protected $diskImageTargetDefaultsDataType = '';
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  protected $machineImageTargetDefaultsType = MachineImageTargetDetails::class;
  protected $machineImageTargetDefaultsDataType = '';
  
  public $name;
  protected $recentImageImportJobsType = ImageImportJob::class;
  protected $recentImageImportJobsDataType = 'array';

  
  public function setCloudStorageUri($cloudStorageUri)
  {
    $this->cloudStorageUri = $cloudStorageUri;
  }
  
  public function getCloudStorageUri()
  {
    return $this->cloudStorageUri;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDiskImageTargetDefaults(DiskImageTargetDetails $diskImageTargetDefaults)
  {
    $this->diskImageTargetDefaults = $diskImageTargetDefaults;
  }
  
  public function getDiskImageTargetDefaults()
  {
    return $this->diskImageTargetDefaults;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setMachineImageTargetDefaults(MachineImageTargetDetails $machineImageTargetDefaults)
  {
    $this->machineImageTargetDefaults = $machineImageTargetDefaults;
  }
  
  public function getMachineImageTargetDefaults()
  {
    return $this->machineImageTargetDefaults;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecentImageImportJobs($recentImageImportJobs)
  {
    $this->recentImageImportJobs = $recentImageImportJobs;
  }
  
  public function getRecentImageImportJobs()
  {
    return $this->recentImageImportJobs;
  }
}


class_alias(ImageImport::class, 'Google_Service_VMMigrationService_ImageImport');
