<?php


namespace Google\Service\StorageBatchOperations;

class Job extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELED = 'CANCELED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'errorSummaries';
  protected $bucketListType = BucketList::class;
  protected $bucketListDataType = '';
  
  public $completeTime;
  protected $countersType = Counters::class;
  protected $countersDataType = '';
  
  public $createTime;
  protected $deleteObjectType = DeleteObject::class;
  protected $deleteObjectDataType = '';
  
  public $description;
  
  public $dryRun;
  protected $errorSummariesType = ErrorSummary::class;
  protected $errorSummariesDataType = 'array';
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $name;
  protected $putMetadataType = PutMetadata::class;
  protected $putMetadataDataType = '';
  protected $putObjectHoldType = PutObjectHold::class;
  protected $putObjectHoldDataType = '';
  protected $rewriteObjectType = RewriteObject::class;
  protected $rewriteObjectDataType = '';
  
  public $scheduleTime;
  
  public $state;

  
  public function setBucketList(BucketList $bucketList)
  {
    $this->bucketList = $bucketList;
  }
  
  public function getBucketList()
  {
    return $this->bucketList;
  }
  
  public function setCompleteTime($completeTime)
  {
    $this->completeTime = $completeTime;
  }
  
  public function getCompleteTime()
  {
    return $this->completeTime;
  }
  
  public function setCounters(Counters $counters)
  {
    $this->counters = $counters;
  }
  
  public function getCounters()
  {
    return $this->counters;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteObject(DeleteObject $deleteObject)
  {
    $this->deleteObject = $deleteObject;
  }
  
  public function getDeleteObject()
  {
    return $this->deleteObject;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setErrorSummaries($errorSummaries)
  {
    $this->errorSummaries = $errorSummaries;
  }
  
  public function getErrorSummaries()
  {
    return $this->errorSummaries;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPutMetadata(PutMetadata $putMetadata)
  {
    $this->putMetadata = $putMetadata;
  }
  
  public function getPutMetadata()
  {
    return $this->putMetadata;
  }
  
  public function setPutObjectHold(PutObjectHold $putObjectHold)
  {
    $this->putObjectHold = $putObjectHold;
  }
  
  public function getPutObjectHold()
  {
    return $this->putObjectHold;
  }
  
  public function setRewriteObject(RewriteObject $rewriteObject)
  {
    $this->rewriteObject = $rewriteObject;
  }
  
  public function getRewriteObject()
  {
    return $this->rewriteObject;
  }
  
  public function setScheduleTime($scheduleTime)
  {
    $this->scheduleTime = $scheduleTime;
  }
  
  public function getScheduleTime()
  {
    return $this->scheduleTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Job::class, 'Google_Service_StorageBatchOperations_Job');
