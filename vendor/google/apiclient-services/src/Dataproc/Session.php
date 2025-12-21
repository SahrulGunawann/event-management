<?php


namespace Google\Service\Dataproc;

class Session extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'stateHistory';
  
  public $createTime;
  
  public $creator;
  protected $environmentConfigType = EnvironmentConfig::class;
  protected $environmentConfigDataType = '';
  protected $jupyterSessionType = JupyterConfig::class;
  protected $jupyterSessionDataType = '';
  
  public $labels;
  
  public $name;
  protected $runtimeConfigType = RuntimeConfig::class;
  protected $runtimeConfigDataType = '';
  protected $runtimeInfoType = RuntimeInfo::class;
  protected $runtimeInfoDataType = '';
  
  public $sessionTemplate;
  protected $sparkConnectSessionType = SparkConnectConfig::class;
  protected $sparkConnectSessionDataType = '';
  
  public $state;
  protected $stateHistoryType = SessionStateHistory::class;
  protected $stateHistoryDataType = 'array';
  
  public $stateMessage;
  
  public $stateTime;
  
  public $user;
  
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
  
  public function setRuntimeInfo(RuntimeInfo $runtimeInfo)
  {
    $this->runtimeInfo = $runtimeInfo;
  }
  
  public function getRuntimeInfo()
  {
    return $this->runtimeInfo;
  }
  
  public function setSessionTemplate($sessionTemplate)
  {
    $this->sessionTemplate = $sessionTemplate;
  }
  
  public function getSessionTemplate()
  {
    return $this->sessionTemplate;
  }
  
  public function setSparkConnectSession(SparkConnectConfig $sparkConnectSession)
  {
    $this->sparkConnectSession = $sparkConnectSession;
  }
  
  public function getSparkConnectSession()
  {
    return $this->sparkConnectSession;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateHistory($stateHistory)
  {
    $this->stateHistory = $stateHistory;
  }
  
  public function getStateHistory()
  {
    return $this->stateHistory;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
  
  public function setStateTime($stateTime)
  {
    $this->stateTime = $stateTime;
  }
  
  public function getStateTime()
  {
    return $this->stateTime;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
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


class_alias(Session::class, 'Google_Service_Dataproc_Session');
