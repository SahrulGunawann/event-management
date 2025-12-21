<?php


namespace Google\Service\Monitoring;

class AlertPolicy extends \Google\Collection
{
  
  public const COMBINER_COMBINE_UNSPECIFIED = 'COMBINE_UNSPECIFIED';
  
  public const COMBINER_AND = 'AND';
  
  public const COMBINER_OR = 'OR';
  
  public const COMBINER_AND_WITH_MATCHING_RESOURCE = 'AND_WITH_MATCHING_RESOURCE';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_WARNING = 'WARNING';
  protected $collection_key = 'notificationChannels';
  protected $alertStrategyType = AlertStrategy::class;
  protected $alertStrategyDataType = '';
  
  public $combiner;
  protected $conditionsType = Condition::class;
  protected $conditionsDataType = 'array';
  protected $creationRecordType = MutationRecord::class;
  protected $creationRecordDataType = '';
  
  public $displayName;
  protected $documentationType = Documentation::class;
  protected $documentationDataType = '';
  
  public $enabled;
  protected $mutationRecordType = MutationRecord::class;
  protected $mutationRecordDataType = '';
  
  public $name;
  
  public $notificationChannels;
  
  public $severity;
  
  public $userLabels;
  protected $validityType = Status::class;
  protected $validityDataType = '';

  
  public function setAlertStrategy(AlertStrategy $alertStrategy)
  {
    $this->alertStrategy = $alertStrategy;
  }
  
  public function getAlertStrategy()
  {
    return $this->alertStrategy;
  }
  
  public function setCombiner($combiner)
  {
    $this->combiner = $combiner;
  }
  
  public function getCombiner()
  {
    return $this->combiner;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setCreationRecord(MutationRecord $creationRecord)
  {
    $this->creationRecord = $creationRecord;
  }
  
  public function getCreationRecord()
  {
    return $this->creationRecord;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentation(Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMutationRecord(MutationRecord $mutationRecord)
  {
    $this->mutationRecord = $mutationRecord;
  }
  
  public function getMutationRecord()
  {
    return $this->mutationRecord;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationChannels($notificationChannels)
  {
    $this->notificationChannels = $notificationChannels;
  }
  
  public function getNotificationChannels()
  {
    return $this->notificationChannels;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
  
  public function setValidity(Status $validity)
  {
    $this->validity = $validity;
  }
  
  public function getValidity()
  {
    return $this->validity;
  }
}


class_alias(AlertPolicy::class, 'Google_Service_Monitoring_AlertPolicy');
