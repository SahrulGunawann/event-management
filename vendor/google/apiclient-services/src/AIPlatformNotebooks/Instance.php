<?php


namespace Google\Service\AIPlatformNotebooks;

class Instance extends \Google\Collection
{
  
  public const HEALTH_STATE_HEALTH_STATE_UNSPECIFIED = 'HEALTH_STATE_UNSPECIFIED';
  
  public const HEALTH_STATE_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const HEALTH_STATE_AGENT_NOT_INSTALLED = 'AGENT_NOT_INSTALLED';
  
  public const HEALTH_STATE_AGENT_NOT_RUNNING = 'AGENT_NOT_RUNNING';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_SUSPENDING = 'SUSPENDING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'upgradeHistory';
  
  public $createTime;
  
  public $creator;
  
  public $disableProxyAccess;
  
  public $enableDeletionProtection;
  
  public $enableManagedEuc;
  
  public $enableThirdPartyIdentity;
  protected $gceSetupType = GceSetup::class;
  protected $gceSetupDataType = '';
  
  public $healthInfo;
  
  public $healthState;
  
  public $id;
  
  public $instanceOwners;
  
  public $labels;
  
  public $name;
  
  public $proxyUri;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $thirdPartyProxyUrl;
  
  public $updateTime;
  protected $upgradeHistoryType = UpgradeHistoryEntry::class;
  protected $upgradeHistoryDataType = 'array';

  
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
  
  public function setDisableProxyAccess($disableProxyAccess)
  {
    $this->disableProxyAccess = $disableProxyAccess;
  }
  
  public function getDisableProxyAccess()
  {
    return $this->disableProxyAccess;
  }
  
  public function setEnableDeletionProtection($enableDeletionProtection)
  {
    $this->enableDeletionProtection = $enableDeletionProtection;
  }
  
  public function getEnableDeletionProtection()
  {
    return $this->enableDeletionProtection;
  }
  
  public function setEnableManagedEuc($enableManagedEuc)
  {
    $this->enableManagedEuc = $enableManagedEuc;
  }
  
  public function getEnableManagedEuc()
  {
    return $this->enableManagedEuc;
  }
  
  public function setEnableThirdPartyIdentity($enableThirdPartyIdentity)
  {
    $this->enableThirdPartyIdentity = $enableThirdPartyIdentity;
  }
  
  public function getEnableThirdPartyIdentity()
  {
    return $this->enableThirdPartyIdentity;
  }
  
  public function setGceSetup(GceSetup $gceSetup)
  {
    $this->gceSetup = $gceSetup;
  }
  
  public function getGceSetup()
  {
    return $this->gceSetup;
  }
  
  public function setHealthInfo($healthInfo)
  {
    $this->healthInfo = $healthInfo;
  }
  
  public function getHealthInfo()
  {
    return $this->healthInfo;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceOwners($instanceOwners)
  {
    $this->instanceOwners = $instanceOwners;
  }
  
  public function getInstanceOwners()
  {
    return $this->instanceOwners;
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
  
  public function setProxyUri($proxyUri)
  {
    $this->proxyUri = $proxyUri;
  }
  
  public function getProxyUri()
  {
    return $this->proxyUri;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setThirdPartyProxyUrl($thirdPartyProxyUrl)
  {
    $this->thirdPartyProxyUrl = $thirdPartyProxyUrl;
  }
  
  public function getThirdPartyProxyUrl()
  {
    return $this->thirdPartyProxyUrl;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgradeHistory($upgradeHistory)
  {
    $this->upgradeHistory = $upgradeHistory;
  }
  
  public function getUpgradeHistory()
  {
    return $this->upgradeHistory;
  }
}


class_alias(Instance::class, 'Google_Service_AIPlatformNotebooks_Instance');
