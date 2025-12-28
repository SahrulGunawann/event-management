<?php


namespace Google\Service\Appengine;

class FirewallRule extends \Google\Model
{
  public const ACTION_UNSPECIFIED_ACTION = 'UNSPECIFIED_ACTION';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_DENY = 'DENY';
  
  public $action;
  
  public $description;
  
  public $priority;
  
  public $sourceRange;

  
  public function setAction($action)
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
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSourceRange($sourceRange)
  {
    $this->sourceRange = $sourceRange;
  }
  
  public function getSourceRange()
  {
    return $this->sourceRange;
  }
}


class_alias(FirewallRule::class, 'Google_Service_Appengine_FirewallRule');
