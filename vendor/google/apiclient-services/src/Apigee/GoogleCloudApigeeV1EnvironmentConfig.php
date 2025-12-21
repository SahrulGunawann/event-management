<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentConfig extends \Google\Collection
{
  protected $collection_key = 'targets';
  protected $addonsConfigType = GoogleCloudApigeeV1RuntimeAddonsConfig::class;
  protected $addonsConfigDataType = '';
  
  public $arcConfigLocation;
  protected $clientIpResolutionConfigType = GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfig::class;
  protected $clientIpResolutionConfigDataType = '';
  
  public $createTime;
  protected $dataCollectorsType = GoogleCloudApigeeV1DataCollectorConfig::class;
  protected $dataCollectorsDataType = 'array';
  protected $debugMaskType = GoogleCloudApigeeV1DebugMask::class;
  protected $debugMaskDataType = '';
  protected $deploymentGroupsType = GoogleCloudApigeeV1DeploymentGroupConfig::class;
  protected $deploymentGroupsDataType = 'array';
  protected $deploymentsType = GoogleCloudApigeeV1DeploymentConfig::class;
  protected $deploymentsDataType = 'array';
  
  public $envScopedRevisionId;
  
  public $featureFlags;
  protected $flowhooksType = GoogleCloudApigeeV1FlowHookConfig::class;
  protected $flowhooksDataType = 'array';
  
  public $forwardProxyUri;
  
  public $gatewayConfigLocation;
  protected $keystoresType = GoogleCloudApigeeV1KeystoreConfig::class;
  protected $keystoresDataType = 'array';
  
  public $name;
  
  public $provider;
  
  public $pubsubTopic;
  protected $resourceReferencesType = GoogleCloudApigeeV1ReferenceConfig::class;
  protected $resourceReferencesDataType = 'array';
  protected $resourcesType = GoogleCloudApigeeV1ResourceConfig::class;
  protected $resourcesDataType = 'array';
  
  public $revisionId;
  
  public $sequenceNumber;
  protected $targetsType = GoogleCloudApigeeV1TargetServerConfig::class;
  protected $targetsDataType = 'array';
  protected $traceConfigType = GoogleCloudApigeeV1RuntimeTraceConfig::class;
  protected $traceConfigDataType = '';
  
  public $uid;

  
  public function setAddonsConfig(GoogleCloudApigeeV1RuntimeAddonsConfig $addonsConfig)
  {
    $this->addonsConfig = $addonsConfig;
  }
  
  public function getAddonsConfig()
  {
    return $this->addonsConfig;
  }
  
  public function setArcConfigLocation($arcConfigLocation)
  {
    $this->arcConfigLocation = $arcConfigLocation;
  }
  
  public function getArcConfigLocation()
  {
    return $this->arcConfigLocation;
  }
  
  public function setClientIpResolutionConfig(GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfig $clientIpResolutionConfig)
  {
    $this->clientIpResolutionConfig = $clientIpResolutionConfig;
  }
  
  public function getClientIpResolutionConfig()
  {
    return $this->clientIpResolutionConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataCollectors($dataCollectors)
  {
    $this->dataCollectors = $dataCollectors;
  }
  
  public function getDataCollectors()
  {
    return $this->dataCollectors;
  }
  
  public function setDebugMask(GoogleCloudApigeeV1DebugMask $debugMask)
  {
    $this->debugMask = $debugMask;
  }
  
  public function getDebugMask()
  {
    return $this->debugMask;
  }
  
  public function setDeploymentGroups($deploymentGroups)
  {
    $this->deploymentGroups = $deploymentGroups;
  }
  
  public function getDeploymentGroups()
  {
    return $this->deploymentGroups;
  }
  
  public function setDeployments($deployments)
  {
    $this->deployments = $deployments;
  }
  
  public function getDeployments()
  {
    return $this->deployments;
  }
  
  public function setEnvScopedRevisionId($envScopedRevisionId)
  {
    $this->envScopedRevisionId = $envScopedRevisionId;
  }
  
  public function getEnvScopedRevisionId()
  {
    return $this->envScopedRevisionId;
  }
  
  public function setFeatureFlags($featureFlags)
  {
    $this->featureFlags = $featureFlags;
  }
  
  public function getFeatureFlags()
  {
    return $this->featureFlags;
  }
  
  public function setFlowhooks($flowhooks)
  {
    $this->flowhooks = $flowhooks;
  }
  
  public function getFlowhooks()
  {
    return $this->flowhooks;
  }
  
  public function setForwardProxyUri($forwardProxyUri)
  {
    $this->forwardProxyUri = $forwardProxyUri;
  }
  
  public function getForwardProxyUri()
  {
    return $this->forwardProxyUri;
  }
  
  public function setGatewayConfigLocation($gatewayConfigLocation)
  {
    $this->gatewayConfigLocation = $gatewayConfigLocation;
  }
  
  public function getGatewayConfigLocation()
  {
    return $this->gatewayConfigLocation;
  }
  
  public function setKeystores($keystores)
  {
    $this->keystores = $keystores;
  }
  
  public function getKeystores()
  {
    return $this->keystores;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setResourceReferences($resourceReferences)
  {
    $this->resourceReferences = $resourceReferences;
  }
  
  public function getResourceReferences()
  {
    return $this->resourceReferences;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSequenceNumber($sequenceNumber)
  {
    $this->sequenceNumber = $sequenceNumber;
  }
  
  public function getSequenceNumber()
  {
    return $this->sequenceNumber;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
  
  public function setTraceConfig(GoogleCloudApigeeV1RuntimeTraceConfig $traceConfig)
  {
    $this->traceConfig = $traceConfig;
  }
  
  public function getTraceConfig()
  {
    return $this->traceConfig;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentConfig');
