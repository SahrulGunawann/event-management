<?php


namespace Google\Service\CloudDeploy;

class PromoteReleaseRule extends \Google\Model
{
  protected $conditionType = AutomationRuleCondition::class;
  protected $conditionDataType = '';
  
  public $destinationPhase;
  
  public $destinationTargetId;
  
  public $id;
  
  public $wait;

  
  public function setCondition(AutomationRuleCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDestinationPhase($destinationPhase)
  {
    $this->destinationPhase = $destinationPhase;
  }
  
  public function getDestinationPhase()
  {
    return $this->destinationPhase;
  }
  
  public function setDestinationTargetId($destinationTargetId)
  {
    $this->destinationTargetId = $destinationTargetId;
  }
  
  public function getDestinationTargetId()
  {
    return $this->destinationTargetId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(PromoteReleaseRule::class, 'Google_Service_CloudDeploy_PromoteReleaseRule');
