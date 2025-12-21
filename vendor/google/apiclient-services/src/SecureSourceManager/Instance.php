<?php


namespace Google\Service\SecureSourceManager;

class Instance extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_NOTE_STATE_NOTE_UNSPECIFIED = 'STATE_NOTE_UNSPECIFIED';
  
  public const STATE_NOTE_PAUSED_CMEK_UNAVAILABLE = 'PAUSED_CMEK_UNAVAILABLE';
  
  public const STATE_NOTE_INSTANCE_RESUMING = 'INSTANCE_RESUMING';
  
  public $createTime;
  protected $hostConfigType = HostConfig::class;
  protected $hostConfigDataType = '';
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  protected $privateConfigType = PrivateConfig::class;
  protected $privateConfigDataType = '';
  
  public $state;
  
  public $stateNote;
  
  public $updateTime;
  protected $workforceIdentityFederationConfigType = WorkforceIdentityFederationConfig::class;
  protected $workforceIdentityFederationConfigDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHostConfig(HostConfig $hostConfig)
  {
    $this->hostConfig = $hostConfig;
  }
  
  public function getHostConfig()
  {
    return $this->hostConfig;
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
  
  public function setPrivateConfig(PrivateConfig $privateConfig)
  {
    $this->privateConfig = $privateConfig;
  }
  
  public function getPrivateConfig()
  {
    return $this->privateConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateNote($stateNote)
  {
    $this->stateNote = $stateNote;
  }
  
  public function getStateNote()
  {
    return $this->stateNote;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWorkforceIdentityFederationConfig(WorkforceIdentityFederationConfig $workforceIdentityFederationConfig)
  {
    $this->workforceIdentityFederationConfig = $workforceIdentityFederationConfig;
  }
  
  public function getWorkforceIdentityFederationConfig()
  {
    return $this->workforceIdentityFederationConfig;
  }
}


class_alias(Instance::class, 'Google_Service_SecureSourceManager_Instance');
