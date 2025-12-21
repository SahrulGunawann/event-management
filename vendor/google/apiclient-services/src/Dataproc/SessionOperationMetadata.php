<?php


namespace Google\Service\Dataproc;

class SessionOperationMetadata extends \Google\Collection
{
  
  public const OPERATION_TYPE_SESSION_OPERATION_TYPE_UNSPECIFIED = 'SESSION_OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE = 'CREATE';
  
  public const OPERATION_TYPE_TERMINATE = 'TERMINATE';
  
  public const OPERATION_TYPE_DELETE = 'DELETE';
  protected $collection_key = 'warnings';
  
  public $createTime;
  
  public $description;
  
  public $doneTime;
  
  public $labels;
  
  public $operationType;
  
  public $session;
  
  public $sessionUuid;
  
  public $warnings;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDoneTime($doneTime)
  {
    $this->doneTime = $doneTime;
  }
  
  public function getDoneTime()
  {
    return $this->doneTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setSessionUuid($sessionUuid)
  {
    $this->sessionUuid = $sessionUuid;
  }
  
  public function getSessionUuid()
  {
    return $this->sessionUuid;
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


class_alias(SessionOperationMetadata::class, 'Google_Service_Dataproc_SessionOperationMetadata');
