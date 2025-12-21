<?php


namespace Google\Service\Firestore;

class TargetChange extends \Google\Collection
{
  
  public const TARGET_CHANGE_TYPE_NO_CHANGE = 'NO_CHANGE';
  
  public const TARGET_CHANGE_TYPE_ADD = 'ADD';
  
  public const TARGET_CHANGE_TYPE_REMOVE = 'REMOVE';
  
  public const TARGET_CHANGE_TYPE_CURRENT = 'CURRENT';
  
  public const TARGET_CHANGE_TYPE_RESET = 'RESET';
  protected $collection_key = 'targetIds';
  protected $causeType = Status::class;
  protected $causeDataType = '';
  
  public $readTime;
  
  public $resumeToken;
  
  public $targetChangeType;
  
  public $targetIds;

  
  public function setCause(Status $cause)
  {
    $this->cause = $cause;
  }
  
  public function getCause()
  {
    return $this->cause;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setResumeToken($resumeToken)
  {
    $this->resumeToken = $resumeToken;
  }
  
  public function getResumeToken()
  {
    return $this->resumeToken;
  }
  
  public function setTargetChangeType($targetChangeType)
  {
    $this->targetChangeType = $targetChangeType;
  }
  
  public function getTargetChangeType()
  {
    return $this->targetChangeType;
  }
  
  public function setTargetIds($targetIds)
  {
    $this->targetIds = $targetIds;
  }
  
  public function getTargetIds()
  {
    return $this->targetIds;
  }
}


class_alias(TargetChange::class, 'Google_Service_Firestore_TargetChange');
