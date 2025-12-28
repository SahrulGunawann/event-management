<?php


namespace Google\Service\Compute;

class RouterNatRule extends \Google\Model
{
  protected $actionType = RouterNatRuleAction::class;
  protected $actionDataType = '';
  
  public $description;
  
  public $match;
  
  public $ruleNumber;

  
  public function setAction(RouterNatRuleAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMatch($match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setRuleNumber($ruleNumber)
  {
    $this->ruleNumber = $ruleNumber;
  }
  
  public function getRuleNumber()
  {
    return $this->ruleNumber;
  }
}


class_alias(RouterNatRule::class, 'Google_Service_Compute_RouterNatRule');
