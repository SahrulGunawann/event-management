<?php


namespace Google\Service\Logging;

class BucketMetadata extends \Google\Model
{
  
  public const STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const STATE_OPERATION_STATE_SCHEDULED = 'OPERATION_STATE_SCHEDULED';
  
  public const STATE_OPERATION_STATE_WAITING_FOR_PERMISSIONS = 'OPERATION_STATE_WAITING_FOR_PERMISSIONS';
  
  public const STATE_OPERATION_STATE_RUNNING = 'OPERATION_STATE_RUNNING';
  
  public const STATE_OPERATION_STATE_SUCCEEDED = 'OPERATION_STATE_SUCCEEDED';
  
  public const STATE_OPERATION_STATE_FAILED = 'OPERATION_STATE_FAILED';
  
  public const STATE_OPERATION_STATE_CANCELLED = 'OPERATION_STATE_CANCELLED';
  
  public const STATE_OPERATION_STATE_PENDING = 'OPERATION_STATE_PENDING';
  protected $createBucketRequestType = CreateBucketRequest::class;
  protected $createBucketRequestDataType = '';
  
  public $endTime;
  
  public $startTime;
  
  public $state;
  protected $updateBucketRequestType = UpdateBucketRequest::class;
  protected $updateBucketRequestDataType = '';

  
  public function setCreateBucketRequest(CreateBucketRequest $createBucketRequest)
  {
    $this->createBucketRequest = $createBucketRequest;
  }
  
  public function getCreateBucketRequest()
  {
    return $this->createBucketRequest;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateBucketRequest(UpdateBucketRequest $updateBucketRequest)
  {
    $this->updateBucketRequest = $updateBucketRequest;
  }
  
  public function getUpdateBucketRequest()
  {
    return $this->updateBucketRequest;
  }
}


class_alias(BucketMetadata::class, 'Google_Service_Logging_BucketMetadata');
