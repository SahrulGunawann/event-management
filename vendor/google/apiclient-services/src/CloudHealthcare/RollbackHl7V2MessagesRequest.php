<?php


namespace Google\Service\CloudHealthcare;

class RollbackHl7V2MessagesRequest extends \Google\Model
{
  
  public const CHANGE_TYPE_CHANGE_TYPE_UNSPECIFIED = 'CHANGE_TYPE_UNSPECIFIED';
  
  public const CHANGE_TYPE_ALL = 'ALL';
  
  public const CHANGE_TYPE_CREATE = 'CREATE';
  
  public const CHANGE_TYPE_UPDATE = 'UPDATE';
  
  public const CHANGE_TYPE_DELETE = 'DELETE';
  
  public $changeType;
  
  public $excludeRollbacks;
  protected $filteringFieldsType = RollbackHL7MessagesFilteringFields::class;
  protected $filteringFieldsDataType = '';
  
  public $force;
  
  public $inputGcsObject;
  
  public $resultGcsBucket;
  
  public $rollbackTime;

  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
  
  public function setExcludeRollbacks($excludeRollbacks)
  {
    $this->excludeRollbacks = $excludeRollbacks;
  }
  
  public function getExcludeRollbacks()
  {
    return $this->excludeRollbacks;
  }
  
  public function setFilteringFields(RollbackHL7MessagesFilteringFields $filteringFields)
  {
    $this->filteringFields = $filteringFields;
  }
  
  public function getFilteringFields()
  {
    return $this->filteringFields;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setInputGcsObject($inputGcsObject)
  {
    $this->inputGcsObject = $inputGcsObject;
  }
  
  public function getInputGcsObject()
  {
    return $this->inputGcsObject;
  }
  
  public function setResultGcsBucket($resultGcsBucket)
  {
    $this->resultGcsBucket = $resultGcsBucket;
  }
  
  public function getResultGcsBucket()
  {
    return $this->resultGcsBucket;
  }
  
  public function setRollbackTime($rollbackTime)
  {
    $this->rollbackTime = $rollbackTime;
  }
  
  public function getRollbackTime()
  {
    return $this->rollbackTime;
  }
}


class_alias(RollbackHl7V2MessagesRequest::class, 'Google_Service_CloudHealthcare_RollbackHl7V2MessagesRequest');
