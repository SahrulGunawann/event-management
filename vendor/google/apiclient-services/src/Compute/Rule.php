<?php


namespace Google\Service\Compute;

class Rule extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $action;
  protected $conditionsType = Condition::class;
  protected $conditionsDataType = 'array';
  
  public $description;
  
  public $ins;
  protected $logConfigsType = LogConfig::class;
  protected $logConfigsDataType = 'array';
  
  public $notIns;
  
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
  
  public function setIns($ins)
  {
    $this->ins = $ins;
  }
  
  public function getIns()
  {
    return $this->ins;
  }
  
  public function setLogConfigs($logConfigs)
  {
    $this->logConfigs = $logConfigs;
  }
  
  public function getLogConfigs()
  {
    return $this->logConfigs;
  }
  
  public function setNotIns($notIns)
  {
    $this->notIns = $notIns;
  }
  
  public function getNotIns()
  {
    return $this->notIns;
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


class_alias(Rule::class, 'Google_Service_Compute_Rule');
