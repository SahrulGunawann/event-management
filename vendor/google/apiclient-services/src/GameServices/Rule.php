<?php


namespace Google\Service\GameServices;

class Rule extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $action;
  protected $conditionsType = Condition::class;
  protected $conditionsDataType = 'array';
  
  public $description;
  
  public $in;
  protected $logConfigType = LogConfig::class;
  protected $logConfigDataType = 'array';
  
  public $notIn;
  
  public $permissions;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIn($in)
  {
    $this->in = $in;
  }
  
  public function getIn()
  {
    return $this->in;
  }
  
  public function setLogConfig($logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setNotIn($notIn)
  {
    $this->notIn = $notIn;
  }
  
  public function getNotIn()
  {
    return $this->notIn;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(Rule::class, 'Google_Service_GameServices_Rule');
