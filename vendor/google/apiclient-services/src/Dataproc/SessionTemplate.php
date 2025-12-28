<?php


namespace Google\Service\Dataproc;

class SessionTemplate extends \Google\Model
{
  
  public $createTime;
  
  public $creator;
  
  public $description;
  protected $environmentConfigType = EnvironmentConfig::class;
  protected $environmentConfigDataType = '';
  protected $jupyterSessionType = JupyterConfig::class;
  protected $jupyterSessionDataType = '';
  
  public $labels;
  
  public $name;
  protected $runtimeConfigType = RuntimeConfig::class;
  protected $runtimeConfigDataType = '';
  protected $sparkConnectSessionType = SparkConnectConfig::class;
  protected $sparkConnectSessionDataType = '';
  
  public $updateTime;
  
  public $uuid;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnvironmentConfig(EnvironmentConfig $environmentConfig)
  {
    $this->environmentConfig = $environmentConfig;
  }
  
  public function getEnvironmentConfig()
  {
    return $this->environmentConfig;
  }
  
  public function setJupyterSession(JupyterConfig $jupyterSession)
  {
    $this->jupyterSession = $jupyterSession;
  }
  
  public function getJupyterSession()
  {
    return $this->jupyterSession;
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
  
  public function setRuntimeConfig(RuntimeConfig $runtimeConfig)
  {
    $this->runtimeConfig = $runtimeConfig;
  }
  
  public function getRuntimeConfig()
  {
    return $this->runtimeConfig;
  }
  
  public function setSparkConnectSession(SparkConnectConfig $sparkConnectSession)
  {
    $this->sparkConnectSession = $sparkConnectSession;
  }
  
  public function getSparkConnectSession()
  {
    return $this->sparkConnectSession;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(SessionTemplate::class, 'Google_Service_Dataproc_SessionTemplate');
