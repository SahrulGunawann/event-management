<?php


namespace Google\Service\GKEHub;

class Membership extends \Google\Model
{
  protected $authorityType = Authority::class;
  protected $authorityDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $description;
  protected $endpointType = MembershipEndpoint::class;
  protected $endpointDataType = '';
  
  public $externalId;
  
  public $labels;
  
  public $lastConnectionTime;
  protected $monitoringConfigType = MonitoringConfig::class;
  protected $monitoringConfigDataType = '';
  
  public $name;
  protected $stateType = MembershipState::class;
  protected $stateDataType = '';
  
  public $uniqueId;
  
  public $updateTime;

  
  public function setAuthority(Authority $authority)
  {
    $this->authority = $authority;
  }
  
  public function getAuthority()
  {
    return $this->authority;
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndpoint(MembershipEndpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setExternalId($externalId)
  {
    $this->externalId = $externalId;
  }
  
  public function getExternalId()
  {
    return $this->externalId;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastConnectionTime($lastConnectionTime)
  {
    $this->lastConnectionTime = $lastConnectionTime;
  }
  
  public function getLastConnectionTime()
  {
    return $this->lastConnectionTime;
  }
  
  public function setMonitoringConfig(MonitoringConfig $monitoringConfig)
  {
    $this->monitoringConfig = $monitoringConfig;
  }
  
  public function getMonitoringConfig()
  {
    return $this->monitoringConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState(MembershipState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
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


class_alias(Membership::class, 'Google_Service_GKEHub_Membership');
