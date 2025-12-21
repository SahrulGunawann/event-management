<?php


namespace Google\Service\NetworkSecurity;

class AuthorizationPolicy extends \Google\Collection
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_DENY = 'DENY';
  protected $collection_key = 'rules';
  
  public $action;
  
  public $createTime;
  
  public $description;
  
  public $labels;
  
  public $name;
  protected $rulesType = Rule::class;
  protected $rulesDataType = 'array';
  
  public $updateTime;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AuthorizationPolicy::class, 'Google_Service_NetworkSecurity_AuthorizationPolicy');
