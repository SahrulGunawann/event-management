<?php


namespace Google\Service\CloudWorkstations;

class Workstation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_STARTING = 'STATE_STARTING';
  
  public const STATE_STATE_RUNNING = 'STATE_RUNNING';
  
  public const STATE_STATE_STOPPING = 'STATE_STOPPING';
  
  public const STATE_STATE_STOPPED = 'STATE_STOPPED';
  
  public $annotations;
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $env;
  
  public $etag;
  
  public $host;
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  protected $runtimeHostType = RuntimeHost::class;
  protected $runtimeHostDataType = '';
  
  public $sourceWorkstation;
  
  public $startTime;
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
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
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRuntimeHost(RuntimeHost $runtimeHost)
  {
    $this->runtimeHost = $runtimeHost;
  }
  
  public function getRuntimeHost()
  {
    return $this->runtimeHost;
  }
  
  public function setSourceWorkstation($sourceWorkstation)
  {
    $this->sourceWorkstation = $sourceWorkstation;
  }
  
  public function getSourceWorkstation()
  {
    return $this->sourceWorkstation;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(Workstation::class, 'Google_Service_CloudWorkstations_Workstation');
