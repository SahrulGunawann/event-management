<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1Rule extends \Google\Collection
{
  
  public const TRIGGER_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TRIGGER_TYPE_ON_CREATE = 'ON_CREATE';
  
  public const TRIGGER_TYPE_ON_UPDATE = 'ON_UPDATE';
  
  public const TRIGGER_TYPE_ON_CREATE_LINK = 'ON_CREATE_LINK';
  
  public const TRIGGER_TYPE_ON_DELETE_LINK = 'ON_DELETE_LINK';
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudContentwarehouseV1Action::class;
  protected $actionsDataType = 'array';
  
  public $condition;
  
  public $description;
  
  public $ruleId;
  
  public $triggerType;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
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
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setTriggerType($triggerType)
  {
    $this->triggerType = $triggerType;
  }
  
  public function getTriggerType()
  {
    return $this->triggerType;
  }
}


class_alias(GoogleCloudContentwarehouseV1Rule::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1Rule');
