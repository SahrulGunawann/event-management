<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataConnector extends \Google\Collection
{
  
  public const ACTION_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const ACTION_STATE_CREATING = 'CREATING';
  
  public const ACTION_STATE_ACTIVE = 'ACTIVE';
  
  public const ACTION_STATE_FAILED = 'FAILED';
  
  public const ACTION_STATE_RUNNING = 'RUNNING';
  
  public const ACTION_STATE_WARNING = 'WARNING';
  
  public const ACTION_STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  
  public const ACTION_STATE_UPDATING = 'UPDATING';
  
  public const CONNECTOR_TYPE_CONNECTOR_TYPE_UNSPECIFIED = 'CONNECTOR_TYPE_UNSPECIFIED';
  
  public const CONNECTOR_TYPE_THIRD_PARTY = 'THIRD_PARTY';
  
  public const CONNECTOR_TYPE_GCP_FHIR = 'GCP_FHIR';
  
  public const CONNECTOR_TYPE_BIG_QUERY = 'BIG_QUERY';
  
  public const CONNECTOR_TYPE_GCS = 'GCS';
  
  public const CONNECTOR_TYPE_GOOGLE_MAIL = 'GOOGLE_MAIL';
  
  public const CONNECTOR_TYPE_GOOGLE_CALENDAR = 'GOOGLE_CALENDAR';
  
  public const CONNECTOR_TYPE_GOOGLE_DRIVE = 'GOOGLE_DRIVE';
  
  public const CONNECTOR_TYPE_NATIVE_CLOUD_IDENTITY = 'NATIVE_CLOUD_IDENTITY';
  
  public const CONNECTOR_TYPE_THIRD_PARTY_FEDERATED = 'THIRD_PARTY_FEDERATED';
  
  public const CONNECTOR_TYPE_THIRD_PARTY_EUA = 'THIRD_PARTY_EUA';
  
  public const CONNECTOR_TYPE_GCNV = 'GCNV';
  
  public const REALTIME_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const REALTIME_STATE_CREATING = 'CREATING';
  
  public const REALTIME_STATE_ACTIVE = 'ACTIVE';
  
  public const REALTIME_STATE_FAILED = 'FAILED';
  
  public const REALTIME_STATE_RUNNING = 'RUNNING';
  
  public const REALTIME_STATE_WARNING = 'WARNING';
  
  public const REALTIME_STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  
  public const REALTIME_STATE_UPDATING = 'UPDATING';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_WARNING = 'WARNING';
  
  public const STATE_INITIALIZATION_FAILED = 'INITIALIZATION_FAILED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const SYNC_MODE_PERIODIC = 'PERIODIC';
  
  public const SYNC_MODE_STREAMING = 'STREAMING';
  
  public const SYNC_MODE_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'staticIpAddresses';
  
  public $aclEnabled;
  protected $actionConfigType = GoogleCloudDiscoveryengineV1alphaActionConfig::class;
  protected $actionConfigDataType = '';
  
  public $actionState;
  protected $alertPolicyConfigsType = GoogleCloudDiscoveryengineV1alphaAlertPolicyConfig::class;
  protected $alertPolicyConfigsDataType = 'array';
  
  public $autoRunDisabled;
  protected $bapConfigType = GoogleCloudDiscoveryengineV1alphaBAPConfig::class;
  protected $bapConfigDataType = '';
  
  public $blockingReasons;
  
  public $connectorModes;
  
  public $connectorType;
  
  public $createEuaSaas;
  
  public $createTime;
  
  public $dataSource;
  protected $destinationConfigsType = GoogleCloudDiscoveryengineV1alphaDestinationConfig::class;
  protected $destinationConfigsDataType = 'array';
  protected $endUserConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig::class;
  protected $endUserConfigDataType = '';
  protected $entitiesType = GoogleCloudDiscoveryengineV1alphaDataConnectorSourceEntity::class;
  protected $entitiesDataType = 'array';
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  protected $federatedConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig::class;
  protected $federatedConfigDataType = '';
  
  public $hybridIngestionDisabled;
  
  public $identityRefreshInterval;
  protected $identityScheduleConfigType = GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig::class;
  protected $identityScheduleConfigDataType = '';
  
  public $incrementalRefreshInterval;
  
  public $incrementalSyncDisabled;
  
  public $jsonParams;
  
  public $kmsKeyName;
  
  public $lastSyncTime;
  
  public $latestPauseTime;
  
  public $name;
  protected $nextSyncTimeType = GoogleTypeDateTime::class;
  protected $nextSyncTimeDataType = '';
  
  public $params;
  
  public $privateConnectivityProjectId;
  
  public $realtimeState;
  protected $realtimeSyncConfigType = GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig::class;
  protected $realtimeSyncConfigDataType = '';
  
  public $refreshInterval;
  
  public $removeParamKeys;
  
  public $state;
  
  public $staticIpAddresses;
  
  public $staticIpEnabled;
  
  public $syncMode;
  
  public $updateTime;

  
  public function setAclEnabled($aclEnabled)
  {
    $this->aclEnabled = $aclEnabled;
  }
  
  public function getAclEnabled()
  {
    return $this->aclEnabled;
  }
  
  public function setActionConfig(GoogleCloudDiscoveryengineV1alphaActionConfig $actionConfig)
  {
    $this->actionConfig = $actionConfig;
  }
  
  public function getActionConfig()
  {
    return $this->actionConfig;
  }
  
  public function setActionState($actionState)
  {
    $this->actionState = $actionState;
  }
  
  public function getActionState()
  {
    return $this->actionState;
  }
  
  public function setAlertPolicyConfigs($alertPolicyConfigs)
  {
    $this->alertPolicyConfigs = $alertPolicyConfigs;
  }
  
  public function getAlertPolicyConfigs()
  {
    return $this->alertPolicyConfigs;
  }
  
  public function setAutoRunDisabled($autoRunDisabled)
  {
    $this->autoRunDisabled = $autoRunDisabled;
  }
  
  public function getAutoRunDisabled()
  {
    return $this->autoRunDisabled;
  }
  
  public function setBapConfig(GoogleCloudDiscoveryengineV1alphaBAPConfig $bapConfig)
  {
    $this->bapConfig = $bapConfig;
  }
  
  public function getBapConfig()
  {
    return $this->bapConfig;
  }
  
  public function setBlockingReasons($blockingReasons)
  {
    $this->blockingReasons = $blockingReasons;
  }
  
  public function getBlockingReasons()
  {
    return $this->blockingReasons;
  }
  
  public function setConnectorModes($connectorModes)
  {
    $this->connectorModes = $connectorModes;
  }
  
  public function getConnectorModes()
  {
    return $this->connectorModes;
  }
  
  public function setConnectorType($connectorType)
  {
    $this->connectorType = $connectorType;
  }
  
  public function getConnectorType()
  {
    return $this->connectorType;
  }
  
  public function setCreateEuaSaas($createEuaSaas)
  {
    $this->createEuaSaas = $createEuaSaas;
  }
  
  public function getCreateEuaSaas()
  {
    return $this->createEuaSaas;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDestinationConfigs($destinationConfigs)
  {
    $this->destinationConfigs = $destinationConfigs;
  }
  
  public function getDestinationConfigs()
  {
    return $this->destinationConfigs;
  }
  
  public function setEndUserConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorEndUserConfig $endUserConfig)
  {
    $this->endUserConfig = $endUserConfig;
  }
  
  public function getEndUserConfig()
  {
    return $this->endUserConfig;
  }
  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFederatedConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorFederatedConfig $federatedConfig)
  {
    $this->federatedConfig = $federatedConfig;
  }
  
  public function getFederatedConfig()
  {
    return $this->federatedConfig;
  }
  
  public function setHybridIngestionDisabled($hybridIngestionDisabled)
  {
    $this->hybridIngestionDisabled = $hybridIngestionDisabled;
  }
  
  public function getHybridIngestionDisabled()
  {
    return $this->hybridIngestionDisabled;
  }
  
  public function setIdentityRefreshInterval($identityRefreshInterval)
  {
    $this->identityRefreshInterval = $identityRefreshInterval;
  }
  
  public function getIdentityRefreshInterval()
  {
    return $this->identityRefreshInterval;
  }
  
  public function setIdentityScheduleConfig(GoogleCloudDiscoveryengineV1alphaIdentityScheduleConfig $identityScheduleConfig)
  {
    $this->identityScheduleConfig = $identityScheduleConfig;
  }
  
  public function getIdentityScheduleConfig()
  {
    return $this->identityScheduleConfig;
  }
  
  public function setIncrementalRefreshInterval($incrementalRefreshInterval)
  {
    $this->incrementalRefreshInterval = $incrementalRefreshInterval;
  }
  
  public function getIncrementalRefreshInterval()
  {
    return $this->incrementalRefreshInterval;
  }
  
  public function setIncrementalSyncDisabled($incrementalSyncDisabled)
  {
    $this->incrementalSyncDisabled = $incrementalSyncDisabled;
  }
  
  public function getIncrementalSyncDisabled()
  {
    return $this->incrementalSyncDisabled;
  }
  
  public function setJsonParams($jsonParams)
  {
    $this->jsonParams = $jsonParams;
  }
  
  public function getJsonParams()
  {
    return $this->jsonParams;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
  
  public function setLatestPauseTime($latestPauseTime)
  {
    $this->latestPauseTime = $latestPauseTime;
  }
  
  public function getLatestPauseTime()
  {
    return $this->latestPauseTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextSyncTime(GoogleTypeDateTime $nextSyncTime)
  {
    $this->nextSyncTime = $nextSyncTime;
  }
  
  public function getNextSyncTime()
  {
    return $this->nextSyncTime;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPrivateConnectivityProjectId($privateConnectivityProjectId)
  {
    $this->privateConnectivityProjectId = $privateConnectivityProjectId;
  }
  
  public function getPrivateConnectivityProjectId()
  {
    return $this->privateConnectivityProjectId;
  }
  
  public function setRealtimeState($realtimeState)
  {
    $this->realtimeState = $realtimeState;
  }
  
  public function getRealtimeState()
  {
    return $this->realtimeState;
  }
  
  public function setRealtimeSyncConfig(GoogleCloudDiscoveryengineV1alphaDataConnectorRealtimeSyncConfig $realtimeSyncConfig)
  {
    $this->realtimeSyncConfig = $realtimeSyncConfig;
  }
  
  public function getRealtimeSyncConfig()
  {
    return $this->realtimeSyncConfig;
  }
  
  public function setRefreshInterval($refreshInterval)
  {
    $this->refreshInterval = $refreshInterval;
  }
  
  public function getRefreshInterval()
  {
    return $this->refreshInterval;
  }
  
  public function setRemoveParamKeys($removeParamKeys)
  {
    $this->removeParamKeys = $removeParamKeys;
  }
  
  public function getRemoveParamKeys()
  {
    return $this->removeParamKeys;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStaticIpAddresses($staticIpAddresses)
  {
    $this->staticIpAddresses = $staticIpAddresses;
  }
  
  public function getStaticIpAddresses()
  {
    return $this->staticIpAddresses;
  }
  
  public function setStaticIpEnabled($staticIpEnabled)
  {
    $this->staticIpEnabled = $staticIpEnabled;
  }
  
  public function getStaticIpEnabled()
  {
    return $this->staticIpEnabled;
  }
  
  public function setSyncMode($syncMode)
  {
    $this->syncMode = $syncMode;
  }
  
  public function getSyncMode()
  {
    return $this->syncMode;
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


class_alias(GoogleCloudDiscoveryengineV1alphaDataConnector::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataConnector');
