<?php


namespace Google\Service\DataFusion;

class Instance extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_AUTO_UPDATING = 'AUTO_UPDATING';
  
  public const STATE_AUTO_UPGRADING = 'AUTO_UPGRADING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_ENABLING = 'ENABLING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_BASIC = 'BASIC';
  
  public const TYPE_ENTERPRISE = 'ENTERPRISE';
  
  public const TYPE_DEVELOPER = 'DEVELOPER';
  protected $collection_key = 'maintenanceEvents';
  protected $acceleratorsType = Accelerator::class;
  protected $acceleratorsDataType = 'array';
  
  public $apiEndpoint;
  protected $availableVersionType = Version::class;
  protected $availableVersionDataType = 'array';
  
  public $createTime;
  protected $cryptoKeyConfigType = CryptoKeyConfig::class;
  protected $cryptoKeyConfigDataType = '';
  
  public $dataplexDataLineageIntegrationEnabled;
  
  public $dataprocServiceAccount;
  
  public $description;
  
  public $disabledReason;
  
  public $displayName;
  
  public $enableRbac;
  
  public $enableStackdriverLogging;
  
  public $enableStackdriverMonitoring;
  
  public $enableZoneSeparation;
  protected $eventPublishConfigType = EventPublishConfig::class;
  protected $eventPublishConfigDataType = '';
  
  public $gcsBucket;
  
  public $labels;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  protected $maintenanceEventsType = MaintenanceEvent::class;
  protected $maintenanceEventsDataType = 'array';
  protected $maintenancePolicyType = MaintenancePolicy::class;
  protected $maintenancePolicyDataType = '';
  protected $monitoringConfigType = MonitoringConfig::class;
  protected $monitoringConfigDataType = '';
  
  public $name;
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $options;
  
  public $p4ServiceAccount;
  
  public $patchRevision;
  
  public $privateInstance;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $serviceAccount;
  
  public $serviceEndpoint;
  
  public $state;
  
  public $stateMessage;
  
  public $tags;
  
  public $tenantProjectId;
  
  public $type;
  
  public $updateTime;
  
  public $version;
  
  public $workforceIdentityServiceEndpoint;
  
  public $zone;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setApiEndpoint($apiEndpoint)
  {
    $this->apiEndpoint = $apiEndpoint;
  }
  
  public function getApiEndpoint()
  {
    return $this->apiEndpoint;
  }
  
  public function setAvailableVersion($availableVersion)
  {
    $this->availableVersion = $availableVersion;
  }
  
  public function getAvailableVersion()
  {
    return $this->availableVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyConfig(CryptoKeyConfig $cryptoKeyConfig)
  {
    $this->cryptoKeyConfig = $cryptoKeyConfig;
  }
  
  public function getCryptoKeyConfig()
  {
    return $this->cryptoKeyConfig;
  }
  
  public function setDataplexDataLineageIntegrationEnabled($dataplexDataLineageIntegrationEnabled)
  {
    $this->dataplexDataLineageIntegrationEnabled = $dataplexDataLineageIntegrationEnabled;
  }
  
  public function getDataplexDataLineageIntegrationEnabled()
  {
    return $this->dataplexDataLineageIntegrationEnabled;
  }
  
  public function setDataprocServiceAccount($dataprocServiceAccount)
  {
    $this->dataprocServiceAccount = $dataprocServiceAccount;
  }
  
  public function getDataprocServiceAccount()
  {
    return $this->dataprocServiceAccount;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabledReason($disabledReason)
  {
    $this->disabledReason = $disabledReason;
  }
  
  public function getDisabledReason()
  {
    return $this->disabledReason;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableRbac($enableRbac)
  {
    $this->enableRbac = $enableRbac;
  }
  
  public function getEnableRbac()
  {
    return $this->enableRbac;
  }
  
  public function setEnableStackdriverLogging($enableStackdriverLogging)
  {
    $this->enableStackdriverLogging = $enableStackdriverLogging;
  }
  
  public function getEnableStackdriverLogging()
  {
    return $this->enableStackdriverLogging;
  }
  
  public function setEnableStackdriverMonitoring($enableStackdriverMonitoring)
  {
    $this->enableStackdriverMonitoring = $enableStackdriverMonitoring;
  }
  
  public function getEnableStackdriverMonitoring()
  {
    return $this->enableStackdriverMonitoring;
  }
  
  public function setEnableZoneSeparation($enableZoneSeparation)
  {
    $this->enableZoneSeparation = $enableZoneSeparation;
  }
  
  public function getEnableZoneSeparation()
  {
    return $this->enableZoneSeparation;
  }
  
  public function setEventPublishConfig(EventPublishConfig $eventPublishConfig)
  {
    $this->eventPublishConfig = $eventPublishConfig;
  }
  
  public function getEventPublishConfig()
  {
    return $this->eventPublishConfig;
  }
  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setMaintenanceEvents($maintenanceEvents)
  {
    $this->maintenanceEvents = $maintenanceEvents;
  }
  
  public function getMaintenanceEvents()
  {
    return $this->maintenanceEvents;
  }
  
  public function setMaintenancePolicy(MaintenancePolicy $maintenancePolicy)
  {
    $this->maintenancePolicy = $maintenancePolicy;
  }
  
  public function getMaintenancePolicy()
  {
    return $this->maintenancePolicy;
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
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setP4ServiceAccount($p4ServiceAccount)
  {
    $this->p4ServiceAccount = $p4ServiceAccount;
  }
  
  public function getP4ServiceAccount()
  {
    return $this->p4ServiceAccount;
  }
  
  public function setPatchRevision($patchRevision)
  {
    $this->patchRevision = $patchRevision;
  }
  
  public function getPatchRevision()
  {
    return $this->patchRevision;
  }
  
  public function setPrivateInstance($privateInstance)
  {
    $this->privateInstance = $privateInstance;
  }
  
  public function getPrivateInstance()
  {
    return $this->privateInstance;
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
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceEndpoint($serviceEndpoint)
  {
    $this->serviceEndpoint = $serviceEndpoint;
  }
  
  public function getServiceEndpoint()
  {
    return $this->serviceEndpoint;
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
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTenantProjectId($tenantProjectId)
  {
    $this->tenantProjectId = $tenantProjectId;
  }
  
  public function getTenantProjectId()
  {
    return $this->tenantProjectId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setWorkforceIdentityServiceEndpoint($workforceIdentityServiceEndpoint)
  {
    $this->workforceIdentityServiceEndpoint = $workforceIdentityServiceEndpoint;
  }
  
  public function getWorkforceIdentityServiceEndpoint()
  {
    return $this->workforceIdentityServiceEndpoint;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Instance::class, 'Google_Service_DataFusion_Instance');
