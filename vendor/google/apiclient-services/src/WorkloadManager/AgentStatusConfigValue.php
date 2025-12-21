<?php


namespace Google\Service\WorkloadManager;

class AgentStatusConfigValue extends \Google\Model
{
  
  public $isDefault;
  
  public $name;
  
  public $value;

  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AgentStatusConfigValue::class, 'Google_Service_WorkloadManager_AgentStatusConfigValue');
