<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ExpressionData extends \Google\Collection
{
  protected $collection_key = 'eventActions';
  protected $conditionsType = GoogleAppsCardV1Condition::class;
  protected $conditionsDataType = 'array';
  protected $eventActionsType = GoogleAppsCardV1EventAction::class;
  protected $eventActionsDataType = 'array';
  
  public $expression;
  
  public $id;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setEventActions($eventActions)
  {
    $this->eventActions = $eventActions;
  }
  
  public function getEventActions()
  {
    return $this->eventActions;
  }
  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleAppsCardV1ExpressionData::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ExpressionData');
