<?php


namespace Google\Service\CloudDeploy;

class AdvanceRolloutRule extends \Google\Collection
{
  protected $collection_key = 'sourcePhases';
  protected $conditionType = AutomationRuleCondition::class;
  protected $conditionDataType = '';
  
  public $id;
  
  public $sourcePhases;
  
  public $wait;

  
  public function setCondition(AutomationRuleCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSourcePhases($sourcePhases)
  {
    $this->sourcePhases = $sourcePhases;
  }
  
  public function getSourcePhases()
  {
    return $this->sourcePhases;
  }
  
  public function setWait($wait)
  {
    $this->wait = $wait;
  }
  
  public function getWait()
  {
    return $this->wait;
  }
}


class_alias(AdvanceRolloutRule::class, 'Google_Service_CloudDeploy_AdvanceRolloutRule');
