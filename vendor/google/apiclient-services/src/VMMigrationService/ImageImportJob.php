<?php


namespace Google\Service\VMMigrationService;

class ImageImportJob extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'warnings';
  
  public $cloudStorageUri;
  
  public $createTime;
  
  public $createdResources;
  protected $diskImageTargetDetailsType = DiskImageTargetDetails::class;
  protected $diskImageTargetDetailsDataType = '';
  
  public $endTime;
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  protected $machineImageTargetDetailsType = MachineImageTargetDetails::class;
  protected $machineImageTargetDetailsDataType = '';
  
  public $name;
  
  public $state;
  protected $stepsType = ImageImportStep::class;
  protected $stepsDataType = 'array';
  protected $warningsType = MigrationWarning::class;
  protected $warningsDataType = 'array';

  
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
  
  public function setCreatedResources($createdResources)
  {
    $this->createdResources = $createdResources;
  }
  
  public function getCreatedResources()
  {
    return $this->createdResources;
  }
  
  public function setDiskImageTargetDetails(DiskImageTargetDetails $diskImageTargetDetails)
  {
    $this->diskImageTargetDetails = $diskImageTargetDetails;
  }
  
  public function getDiskImageTargetDetails()
  {
    return $this->diskImageTargetDetails;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setMachineImageTargetDetails(MachineImageTargetDetails $machineImageTargetDetails)
  {
    $this->machineImageTargetDetails = $machineImageTargetDetails;
  }
  
  public function getMachineImageTargetDetails()
  {
    return $this->machineImageTargetDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(ImageImportJob::class, 'Google_Service_VMMigrationService_ImageImportJob');
