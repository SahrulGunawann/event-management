<?php


namespace Google\Service\ApigeeRegistry;

class Instance extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  protected $buildType = Build::class;
  protected $buildDataType = '';
  protected $configType = Config::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $name;
  
  public $state;
  
  public $stateMessage;
  
  public $updateTime;

  
  public function setBuild(Build $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setConfig(Config $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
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


class_alias(Instance::class, 'Google_Service_ApigeeRegistry_Instance');
