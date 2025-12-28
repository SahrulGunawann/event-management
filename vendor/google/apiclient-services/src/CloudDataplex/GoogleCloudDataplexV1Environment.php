<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Environment extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $endpointsType = GoogleCloudDataplexV1EnvironmentEndpoints::class;
  protected $endpointsDataType = '';
  protected $infrastructureSpecType = GoogleCloudDataplexV1EnvironmentInfrastructureSpec::class;
  protected $infrastructureSpecDataType = '';
  
  public $labels;
  
  public $name;
  protected $sessionSpecType = GoogleCloudDataplexV1EnvironmentSessionSpec::class;
  protected $sessionSpecDataType = '';
  protected $sessionStatusType = GoogleCloudDataplexV1EnvironmentSessionStatus::class;
  protected $sessionStatusDataType = '';
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndpoints(GoogleCloudDataplexV1EnvironmentEndpoints $endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setInfrastructureSpec(GoogleCloudDataplexV1EnvironmentInfrastructureSpec $infrastructureSpec)
  {
    $this->infrastructureSpec = $infrastructureSpec;
  }
  
  public function getInfrastructureSpec()
  {
    return $this->infrastructureSpec;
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
  
  public function setSessionSpec(GoogleCloudDataplexV1EnvironmentSessionSpec $sessionSpec)
  {
    $this->sessionSpec = $sessionSpec;
  }
  
  public function getSessionSpec()
  {
    return $this->sessionSpec;
  }
  
  public function setSessionStatus(GoogleCloudDataplexV1EnvironmentSessionStatus $sessionStatus)
  {
    $this->sessionStatus = $sessionStatus;
  }
  
  public function getSessionStatus()
  {
    return $this->sessionStatus;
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


class_alias(GoogleCloudDataplexV1Environment::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Environment');
