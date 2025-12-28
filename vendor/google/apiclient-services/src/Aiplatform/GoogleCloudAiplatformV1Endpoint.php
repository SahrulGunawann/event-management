<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Endpoint extends \Google\Collection
{
  protected $collection_key = 'deployedModels';
  protected $clientConnectionConfigType = GoogleCloudAiplatformV1ClientConnectionConfig::class;
  protected $clientConnectionConfigDataType = '';
  
  public $createTime;
  
  public $dedicatedEndpointDns;
  
  public $dedicatedEndpointEnabled;
  protected $deployedModelsType = GoogleCloudAiplatformV1DeployedModel::class;
  protected $deployedModelsDataType = 'array';
  
  public $description;
  
  public $displayName;
  
  public $enablePrivateServiceConnect;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $etag;
  protected $gdcConfigType = GoogleCloudAiplatformV1GdcConfig::class;
  protected $gdcConfigDataType = '';
  protected $genAiAdvancedFeaturesConfigType = GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfig::class;
  protected $genAiAdvancedFeaturesConfigDataType = '';
  
  public $labels;
  
  public $modelDeploymentMonitoringJob;
  
  public $name;
  
  public $network;
  protected $predictRequestResponseLoggingConfigType = GoogleCloudAiplatformV1PredictRequestResponseLoggingConfig::class;
  protected $predictRequestResponseLoggingConfigDataType = '';
  protected $privateServiceConnectConfigType = GoogleCloudAiplatformV1PrivateServiceConnectConfig::class;
  protected $privateServiceConnectConfigDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $trafficSplit;
  
  public $updateTime;

  
  public function setClientConnectionConfig(GoogleCloudAiplatformV1ClientConnectionConfig $clientConnectionConfig)
  {
    $this->clientConnectionConfig = $clientConnectionConfig;
  }
  
  public function getClientConnectionConfig()
  {
    return $this->clientConnectionConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDedicatedEndpointDns($dedicatedEndpointDns)
  {
    $this->dedicatedEndpointDns = $dedicatedEndpointDns;
  }
  
  public function getDedicatedEndpointDns()
  {
    return $this->dedicatedEndpointDns;
  }
  
  public function setDedicatedEndpointEnabled($dedicatedEndpointEnabled)
  {
    $this->dedicatedEndpointEnabled = $dedicatedEndpointEnabled;
  }
  
  public function getDedicatedEndpointEnabled()
  {
    return $this->dedicatedEndpointEnabled;
  }
  
  public function setDeployedModels($deployedModels)
  {
    $this->deployedModels = $deployedModels;
  }
  
  public function getDeployedModels()
  {
    return $this->deployedModels;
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
  
  public function setEnablePrivateServiceConnect($enablePrivateServiceConnect)
  {
    $this->enablePrivateServiceConnect = $enablePrivateServiceConnect;
  }
  
  public function getEnablePrivateServiceConnect()
  {
    return $this->enablePrivateServiceConnect;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGdcConfig(GoogleCloudAiplatformV1GdcConfig $gdcConfig)
  {
    $this->gdcConfig = $gdcConfig;
  }
  
  public function getGdcConfig()
  {
    return $this->gdcConfig;
  }
  
  public function setGenAiAdvancedFeaturesConfig(GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfig $genAiAdvancedFeaturesConfig)
  {
    $this->genAiAdvancedFeaturesConfig = $genAiAdvancedFeaturesConfig;
  }
  
  public function getGenAiAdvancedFeaturesConfig()
  {
    return $this->genAiAdvancedFeaturesConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setModelDeploymentMonitoringJob($modelDeploymentMonitoringJob)
  {
    $this->modelDeploymentMonitoringJob = $modelDeploymentMonitoringJob;
  }
  
  public function getModelDeploymentMonitoringJob()
  {
    return $this->modelDeploymentMonitoringJob;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPredictRequestResponseLoggingConfig(GoogleCloudAiplatformV1PredictRequestResponseLoggingConfig $predictRequestResponseLoggingConfig)
  {
    $this->predictRequestResponseLoggingConfig = $predictRequestResponseLoggingConfig;
  }
  
  public function getPredictRequestResponseLoggingConfig()
  {
    return $this->predictRequestResponseLoggingConfig;
  }
  
  public function setPrivateServiceConnectConfig(GoogleCloudAiplatformV1PrivateServiceConnectConfig $privateServiceConnectConfig)
  {
    $this->privateServiceConnectConfig = $privateServiceConnectConfig;
  }
  
  public function getPrivateServiceConnectConfig()
  {
    return $this->privateServiceConnectConfig;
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
  
  public function setTrafficSplit($trafficSplit)
  {
    $this->trafficSplit = $trafficSplit;
  }
  
  public function getTrafficSplit()
  {
    return $this->trafficSplit;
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


class_alias(GoogleCloudAiplatformV1Endpoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Endpoint');
