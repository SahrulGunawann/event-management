<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1Connection extends \Google\Collection
{
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_PREVIEW = 'PREVIEW';
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_GA = 'GA';
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_TEST = 'TEST';
  
  public const CONNECTOR_VERSION_LAUNCH_STAGE_PRIVATE_PREVIEW = 'PRIVATE_PREVIEW';
  
  public const EVENTING_ENABLEMENT_TYPE_EVENTING_ENABLEMENT_TYPE_UNSPECIFIED = 'EVENTING_ENABLEMENT_TYPE_UNSPECIFIED';
  
  public const EVENTING_ENABLEMENT_TYPE_EVENTING_AND_CONNECTION = 'EVENTING_AND_CONNECTION';
  
  public const EVENTING_ENABLEMENT_TYPE_ONLY_EVENTING = 'ONLY_EVENTING';
  
  public const SUBSCRIPTION_TYPE_SUBSCRIPTION_TYPE_UNSPECIFIED = 'SUBSCRIPTION_TYPE_UNSPECIFIED';
  
  public const SUBSCRIPTION_TYPE_PAY_G = 'PAY_G';
  
  public const SUBSCRIPTION_TYPE_PAID = 'PAID';
  protected $collection_key = 'trafficShapingConfigs';
  
  public $asyncOperationsEnabled;
  protected $authConfigType = GoogleCloudConnectorsV1AuthConfig::class;
  protected $authConfigDataType = '';
  
  public $authOverrideEnabled;
  protected $billingConfigType = GoogleCloudConnectorsV1BillingConfig::class;
  protected $billingConfigDataType = '';
  protected $configVariablesType = GoogleCloudConnectorsV1ConfigVariable::class;
  protected $configVariablesDataType = 'array';
  
  public $connectionRevision;
  
  public $connectorVersion;
  protected $connectorVersionInfraConfigType = GoogleCloudConnectorsV1ConnectorVersionInfraConfig::class;
  protected $connectorVersionInfraConfigDataType = '';
  
  public $connectorVersionLaunchStage;
  
  public $createTime;
  
  public $description;
  protected $destinationConfigsType = GoogleCloudConnectorsV1DestinationConfig::class;
  protected $destinationConfigsDataType = 'array';
  
  public $envoyImageLocation;
  protected $euaOauthAuthConfigType = GoogleCloudConnectorsV1AuthConfig::class;
  protected $euaOauthAuthConfigDataType = '';
  protected $eventingConfigType = GoogleCloudConnectorsV1EventingConfig::class;
  protected $eventingConfigDataType = '';
  
  public $eventingEnablementType;
  protected $eventingRuntimeDataType = GoogleCloudConnectorsV1EventingRuntimeData::class;
  protected $eventingRuntimeDataDataType = '';
  
  public $fallbackOnAdminCredentials;
  
  public $host;
  
  public $imageLocation;
  
  public $isTrustedTester;
  
  public $labels;
  protected $lockConfigType = GoogleCloudConnectorsV1LockConfig::class;
  protected $lockConfigDataType = '';
  protected $logConfigType = GoogleCloudConnectorsV1LogConfig::class;
  protected $logConfigDataType = '';
  
  public $name;
  protected $nodeConfigType = GoogleCloudConnectorsV1NodeConfig::class;
  protected $nodeConfigDataType = '';
  
  public $serviceAccount;
  
  public $serviceDirectory;
  protected $sslConfigType = GoogleCloudConnectorsV1SslConfig::class;
  protected $sslConfigDataType = '';
  protected $statusType = GoogleCloudConnectorsV1ConnectionStatus::class;
  protected $statusDataType = '';
  
  public $subscriptionType;
  
  public $suspended;
  
  public $tlsServiceDirectory;
  protected $trafficShapingConfigsType = GoogleCloudConnectorsV1TrafficShapingConfig::class;
  protected $trafficShapingConfigsDataType = 'array';
  
  public $updateTime;

  
  public function setAsyncOperationsEnabled($asyncOperationsEnabled)
  {
    $this->asyncOperationsEnabled = $asyncOperationsEnabled;
  }
  
  public function getAsyncOperationsEnabled()
  {
    return $this->asyncOperationsEnabled;
  }
  
  public function setAuthConfig(GoogleCloudConnectorsV1AuthConfig $authConfig)
  {
    $this->authConfig = $authConfig;
  }
  
  public function getAuthConfig()
  {
    return $this->authConfig;
  }
  
  public function setAuthOverrideEnabled($authOverrideEnabled)
  {
    $this->authOverrideEnabled = $authOverrideEnabled;
  }
  
  public function getAuthOverrideEnabled()
  {
    return $this->authOverrideEnabled;
  }
  
  public function setBillingConfig(GoogleCloudConnectorsV1BillingConfig $billingConfig)
  {
    $this->billingConfig = $billingConfig;
  }
  
  public function getBillingConfig()
  {
    return $this->billingConfig;
  }
  
  public function setConfigVariables($configVariables)
  {
    $this->configVariables = $configVariables;
  }
  
  public function getConfigVariables()
  {
    return $this->configVariables;
  }
  
  public function setConnectionRevision($connectionRevision)
  {
    $this->connectionRevision = $connectionRevision;
  }
  
  public function getConnectionRevision()
  {
    return $this->connectionRevision;
  }
  
  public function setConnectorVersion($connectorVersion)
  {
    $this->connectorVersion = $connectorVersion;
  }
  
  public function getConnectorVersion()
  {
    return $this->connectorVersion;
  }
  
  public function setConnectorVersionInfraConfig(GoogleCloudConnectorsV1ConnectorVersionInfraConfig $connectorVersionInfraConfig)
  {
    $this->connectorVersionInfraConfig = $connectorVersionInfraConfig;
  }
  
  public function getConnectorVersionInfraConfig()
  {
    return $this->connectorVersionInfraConfig;
  }
  
  public function setConnectorVersionLaunchStage($connectorVersionLaunchStage)
  {
    $this->connectorVersionLaunchStage = $connectorVersionLaunchStage;
  }
  
  public function getConnectorVersionLaunchStage()
  {
    return $this->connectorVersionLaunchStage;
  }
  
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
  
  public function setDestinationConfigs($destinationConfigs)
  {
    $this->destinationConfigs = $destinationConfigs;
  }
  
  public function getDestinationConfigs()
  {
    return $this->destinationConfigs;
  }
  
  public function setEnvoyImageLocation($envoyImageLocation)
  {
    $this->envoyImageLocation = $envoyImageLocation;
  }
  
  public function getEnvoyImageLocation()
  {
    return $this->envoyImageLocation;
  }
  
  public function setEuaOauthAuthConfig(GoogleCloudConnectorsV1AuthConfig $euaOauthAuthConfig)
  {
    $this->euaOauthAuthConfig = $euaOauthAuthConfig;
  }
  
  public function getEuaOauthAuthConfig()
  {
    return $this->euaOauthAuthConfig;
  }
  
  public function setEventingConfig(GoogleCloudConnectorsV1EventingConfig $eventingConfig)
  {
    $this->eventingConfig = $eventingConfig;
  }
  
  public function getEventingConfig()
  {
    return $this->eventingConfig;
  }
  
  public function setEventingEnablementType($eventingEnablementType)
  {
    $this->eventingEnablementType = $eventingEnablementType;
  }
  
  public function getEventingEnablementType()
  {
    return $this->eventingEnablementType;
  }
  
  public function setEventingRuntimeData(GoogleCloudConnectorsV1EventingRuntimeData $eventingRuntimeData)
  {
    $this->eventingRuntimeData = $eventingRuntimeData;
  }
  
  public function getEventingRuntimeData()
  {
    return $this->eventingRuntimeData;
  }
  
  public function setFallbackOnAdminCredentials($fallbackOnAdminCredentials)
  {
    $this->fallbackOnAdminCredentials = $fallbackOnAdminCredentials;
  }
  
  public function getFallbackOnAdminCredentials()
  {
    return $this->fallbackOnAdminCredentials;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setImageLocation($imageLocation)
  {
    $this->imageLocation = $imageLocation;
  }
  
  public function getImageLocation()
  {
    return $this->imageLocation;
  }
  
  public function setIsTrustedTester($isTrustedTester)
  {
    $this->isTrustedTester = $isTrustedTester;
  }
  
  public function getIsTrustedTester()
  {
    return $this->isTrustedTester;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLockConfig(GoogleCloudConnectorsV1LockConfig $lockConfig)
  {
    $this->lockConfig = $lockConfig;
  }
  
  public function getLockConfig()
  {
    return $this->lockConfig;
  }
  
  public function setLogConfig(GoogleCloudConnectorsV1LogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeConfig(GoogleCloudConnectorsV1NodeConfig $nodeConfig)
  {
    $this->nodeConfig = $nodeConfig;
  }
  
  public function getNodeConfig()
  {
    return $this->nodeConfig;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServiceDirectory($serviceDirectory)
  {
    $this->serviceDirectory = $serviceDirectory;
  }
  
  public function getServiceDirectory()
  {
    return $this->serviceDirectory;
  }
  
  public function setSslConfig(GoogleCloudConnectorsV1SslConfig $sslConfig)
  {
    $this->sslConfig = $sslConfig;
  }
  
  public function getSslConfig()
  {
    return $this->sslConfig;
  }
  
  public function setStatus(GoogleCloudConnectorsV1ConnectionStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSubscriptionType($subscriptionType)
  {
    $this->subscriptionType = $subscriptionType;
  }
  
  public function getSubscriptionType()
  {
    return $this->subscriptionType;
  }
  
  public function setSuspended($suspended)
  {
    $this->suspended = $suspended;
  }
  
  public function getSuspended()
  {
    return $this->suspended;
  }
  
  public function setTlsServiceDirectory($tlsServiceDirectory)
  {
    $this->tlsServiceDirectory = $tlsServiceDirectory;
  }
  
  public function getTlsServiceDirectory()
  {
    return $this->tlsServiceDirectory;
  }
  
  public function setTrafficShapingConfigs($trafficShapingConfigs)
  {
    $this->trafficShapingConfigs = $trafficShapingConfigs;
  }
  
  public function getTrafficShapingConfigs()
  {
    return $this->trafficShapingConfigs;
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


class_alias(GoogleCloudConnectorsV1Connection::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1Connection');
