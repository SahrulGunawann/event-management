<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoNextTask extends \Google\Collection
{
  protected $collection_key = 'combinedConditions';
  protected $combinedConditionsType = EnterpriseCrmEventbusProtoCombinedCondition::class;
  protected $combinedConditionsDataType = 'array';
  
  public $condition;
  
  public $description;
  
  public $label;
  
  public $taskConfigId;
  
  public $taskNumber;

  
  public function setCombinedConditions($combinedConditions)
  {
    $this->combinedConditions = $combinedConditions;
  }
  
  public function getCombinedConditions()
  {
    return $this->combinedConditions;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setTaskConfigId($taskConfigId)
  {
    $this->taskConfigId = $taskConfigId;
  }
  
  public function getTaskConfigId()
  {
    return $this->taskConfigId;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
}


class_alias(EnterpriseCrmEventbusProtoNextTask::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoNextTask');
