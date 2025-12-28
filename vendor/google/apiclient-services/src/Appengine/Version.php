<?php


namespace Google\Service\Appengine;

class Version extends \Google\Collection
{
  
  public const SERVING_STATUS_SERVING_STATUS_UNSPECIFIED = 'SERVING_STATUS_UNSPECIFIED';
  
  public const SERVING_STATUS_SERVING = 'SERVING';
  
  public const SERVING_STATUS_STOPPED = 'STOPPED';
  protected $collection_key = 'zones';
  protected $apiConfigType = ApiConfigHandler::class;
  protected $apiConfigDataType = '';
  
  public $appEngineApis;
  protected $automaticScalingType = AutomaticScaling::class;
  protected $automaticScalingDataType = '';
  protected $basicScalingType = BasicScaling::class;
  protected $basicScalingDataType = '';
  
  public $betaSettings;
  
  public $buildEnvVariables;
  
  public $createTime;
  
  public $createdBy;
  
  public $defaultExpiration;
  protected $deploymentType = Deployment::class;
  protected $deploymentDataType = '';
  
  public $diskUsageBytes;
  protected $endpointsApiServiceType = EndpointsApiService::class;
  protected $endpointsApiServiceDataType = '';
  protected $entrypointType = Entrypoint::class;
  protected $entrypointDataType = '';
  
  public $env;
  
  public $envVariables;
  protected $errorHandlersType = ErrorHandler::class;
  protected $errorHandlersDataType = 'array';
  protected $flexibleRuntimeSettingsType = FlexibleRuntimeSettings::class;
  protected $flexibleRuntimeSettingsDataType = '';
  
  public $generatedCustomerMetadata;
  protected $handlersType = UrlMap::class;
  protected $handlersDataType = 'array';
  protected $healthCheckType = HealthCheck::class;
  protected $healthCheckDataType = '';
  
  public $id;
  
  public $inboundServices;
  
  public $instanceClass;
  protected $librariesType = Library::class;
  protected $librariesDataType = 'array';
  protected $livenessCheckType = LivenessCheck::class;
  protected $livenessCheckDataType = '';
  protected $manualScalingType = ManualScaling::class;
  protected $manualScalingDataType = '';
  
  public $name;
  protected $networkType = Network::class;
  protected $networkDataType = '';
  
  public $nobuildFilesRegex;
  protected $readinessCheckType = ReadinessCheck::class;
  protected $readinessCheckDataType = '';
  protected $resourcesType = Resources::class;
  protected $resourcesDataType = '';
  
  public $runtime;
  
  public $runtimeApiVersion;
  
  public $runtimeChannel;
  
  public $runtimeMainExecutablePath;
  
  public $serviceAccount;
  
  public $servingStatus;
  
  public $threadsafe;
  
  public $versionUrl;
  
  public $vm;
  protected $vpcAccessConnectorType = VpcAccessConnector::class;
  protected $vpcAccessConnectorDataType = '';
  
  public $zones;

  
  public function setApiConfig(ApiConfigHandler $apiConfig)
  {
    $this->apiConfig = $apiConfig;
  }
  
  public function getApiConfig()
  {
    return $this->apiConfig;
  }
  
  public function setAppEngineApis($appEngineApis)
  {
    $this->appEngineApis = $appEngineApis;
  }
  
  public function getAppEngineApis()
  {
    return $this->appEngineApis;
  }
  
  public function setAutomaticScaling(AutomaticScaling $automaticScaling)
  {
    $this->automaticScaling = $automaticScaling;
  }
  
  public function getAutomaticScaling()
  {
    return $this->automaticScaling;
  }
  
  public function setBasicScaling(BasicScaling $basicScaling)
  {
    $this->basicScaling = $basicScaling;
  }
  
  public function getBasicScaling()
  {
    return $this->basicScaling;
  }
  
  public function setBetaSettings($betaSettings)
  {
    $this->betaSettings = $betaSettings;
  }
  
  public function getBetaSettings()
  {
    return $this->betaSettings;
  }
  
  public function setBuildEnvVariables($buildEnvVariables)
  {
    $this->buildEnvVariables = $buildEnvVariables;
  }
  
  public function getBuildEnvVariables()
  {
    return $this->buildEnvVariables;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatedBy($createdBy)
  {
    $this->createdBy = $createdBy;
  }
  
  public function getCreatedBy()
  {
    return $this->createdBy;
  }
  
  public function setDefaultExpiration($defaultExpiration)
  {
    $this->defaultExpiration = $defaultExpiration;
  }
  
  public function getDefaultExpiration()
  {
    return $this->defaultExpiration;
  }
  
  public function setDeployment(Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDiskUsageBytes($diskUsageBytes)
  {
    $this->diskUsageBytes = $diskUsageBytes;
  }
  
  public function getDiskUsageBytes()
  {
    return $this->diskUsageBytes;
  }
  
  public function setEndpointsApiService(EndpointsApiService $endpointsApiService)
  {
    $this->endpointsApiService = $endpointsApiService;
  }
  
  public function getEndpointsApiService()
  {
    return $this->endpointsApiService;
  }
  
  public function setEntrypoint(Entrypoint $entrypoint)
  {
    $this->entrypoint = $entrypoint;
  }
  
  public function getEntrypoint()
  {
    return $this->entrypoint;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setEnvVariables($envVariables)
  {
    $this->envVariables = $envVariables;
  }
  
  public function getEnvVariables()
  {
    return $this->envVariables;
  }
  
  public function setErrorHandlers($errorHandlers)
  {
    $this->errorHandlers = $errorHandlers;
  }
  
  public function getErrorHandlers()
  {
    return $this->errorHandlers;
  }
  
  public function setFlexibleRuntimeSettings(FlexibleRuntimeSettings $flexibleRuntimeSettings)
  {
    $this->flexibleRuntimeSettings = $flexibleRuntimeSettings;
  }
  
  public function getFlexibleRuntimeSettings()
  {
    return $this->flexibleRuntimeSettings;
  }
  
  public function setGeneratedCustomerMetadata($generatedCustomerMetadata)
  {
    $this->generatedCustomerMetadata = $generatedCustomerMetadata;
  }
  
  public function getGeneratedCustomerMetadata()
  {
    return $this->generatedCustomerMetadata;
  }
  
  public function setHandlers($handlers)
  {
    $this->handlers = $handlers;
  }
  
  public function getHandlers()
  {
    return $this->handlers;
  }
  
  public function setHealthCheck(HealthCheck $healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInboundServices($inboundServices)
  {
    $this->inboundServices = $inboundServices;
  }
  
  public function getInboundServices()
  {
    return $this->inboundServices;
  }
  
  public function setInstanceClass($instanceClass)
  {
    $this->instanceClass = $instanceClass;
  }
  
  public function getInstanceClass()
  {
    return $this->instanceClass;
  }
  
  public function setLibraries($libraries)
  {
    $this->libraries = $libraries;
  }
  
  public function getLibraries()
  {
    return $this->libraries;
  }
  
  public function setLivenessCheck(LivenessCheck $livenessCheck)
  {
    $this->livenessCheck = $livenessCheck;
  }
  
  public function getLivenessCheck()
  {
    return $this->livenessCheck;
  }
  
  public function setManualScaling(ManualScaling $manualScaling)
  {
    $this->manualScaling = $manualScaling;
  }
  
  public function getManualScaling()
  {
    return $this->manualScaling;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork(Network $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNobuildFilesRegex($nobuildFilesRegex)
  {
    $this->nobuildFilesRegex = $nobuildFilesRegex;
  }
  
  public function getNobuildFilesRegex()
  {
    return $this->nobuildFilesRegex;
  }
  
  public function setReadinessCheck(ReadinessCheck $readinessCheck)
  {
    $this->readinessCheck = $readinessCheck;
  }
  
  public function getReadinessCheck()
  {
    return $this->readinessCheck;
  }
  
  public function setResources(Resources $resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRuntime($runtime)
  {
    $this->runtime = $runtime;
  }
  
  public function getRuntime()
  {
    return $this->runtime;
  }
  
  public function setRuntimeApiVersion($runtimeApiVersion)
  {
    $this->runtimeApiVersion = $runtimeApiVersion;
  }
  
  public function getRuntimeApiVersion()
  {
    return $this->runtimeApiVersion;
  }
  
  public function setRuntimeChannel($runtimeChannel)
  {
    $this->runtimeChannel = $runtimeChannel;
  }
  
  public function getRuntimeChannel()
  {
    return $this->runtimeChannel;
  }
  
  public function setRuntimeMainExecutablePath($runtimeMainExecutablePath)
  {
    $this->runtimeMainExecutablePath = $runtimeMainExecutablePath;
  }
  
  public function getRuntimeMainExecutablePath()
  {
    return $this->runtimeMainExecutablePath;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setServingStatus($servingStatus)
  {
    $this->servingStatus = $servingStatus;
  }
  
  public function getServingStatus()
  {
    return $this->servingStatus;
  }
  
  public function setThreadsafe($threadsafe)
  {
    $this->threadsafe = $threadsafe;
  }
  
  public function getThreadsafe()
  {
    return $this->threadsafe;
  }
  
  public function setVersionUrl($versionUrl)
  {
    $this->versionUrl = $versionUrl;
  }
  
  public function getVersionUrl()
  {
    return $this->versionUrl;
  }
  
  public function setVm($vm)
  {
    $this->vm = $vm;
  }
  
  public function getVm()
  {
    return $this->vm;
  }
  
  public function setVpcAccessConnector(VpcAccessConnector $vpcAccessConnector)
  {
    $this->vpcAccessConnector = $vpcAccessConnector;
  }
  
  public function getVpcAccessConnector()
  {
    return $this->vpcAccessConnector;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(Version::class, 'Google_Service_Appengine_Version');
