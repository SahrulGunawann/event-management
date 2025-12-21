<?php


namespace Google\Service\VMMigrationService;

class DiskMigrationJob extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_READY = 'READY';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'steps';
  protected $awsSourceDiskDetailsType = AwsSourceDiskDetails::class;
  protected $awsSourceDiskDetailsDataType = '';
  
  public $createTime;
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $name;
  
  public $state;
  protected $stepsType = DiskMigrationStep::class;
  protected $stepsDataType = 'array';
  protected $targetDetailsType = DiskMigrationJobTargetDetails::class;
  protected $targetDetailsDataType = '';
  
  public $updateTime;

  
  public function setAwsSourceDiskDetails(AwsSourceDiskDetails $awsSourceDiskDetails)
  {
    $this->awsSourceDiskDetails = $awsSourceDiskDetails;
  }
  
  public function getAwsSourceDiskDetails()
  {
    return $this->awsSourceDiskDetails;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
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
  
  public function setTargetDetails(DiskMigrationJobTargetDetails $targetDetails)
  {
    $this->targetDetails = $targetDetails;
  }
  
  public function getTargetDetails()
  {
    return $this->targetDetails;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(DiskMigrationJob::class, 'Google_Service_VMMigrationService_DiskMigrationJob');
