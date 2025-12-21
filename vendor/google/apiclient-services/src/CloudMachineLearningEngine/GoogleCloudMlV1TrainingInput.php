<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1TrainingInput extends \Google\Collection
{
  
  public const SCALE_TIER_BASIC = 'BASIC';
  
  public const SCALE_TIER_STANDARD_1 = 'STANDARD_1';
  
  public const SCALE_TIER_PREMIUM_1 = 'PREMIUM_1';
  
  public const SCALE_TIER_BASIC_GPU = 'BASIC_GPU';
  
  public const SCALE_TIER_BASIC_TPU = 'BASIC_TPU';
  
  public const SCALE_TIER_CUSTOM = 'CUSTOM';
  protected $collection_key = 'packageUris';
  
  public $args;
  
  public $enableWebAccess;
  protected $encryptionConfigType = GoogleCloudMlV1EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $evaluatorConfigType = GoogleCloudMlV1ReplicaConfig::class;
  protected $evaluatorConfigDataType = '';
  
  public $evaluatorCount;
  
  public $evaluatorType;
  protected $hyperparametersType = GoogleCloudMlV1HyperparameterSpec::class;
  protected $hyperparametersDataType = '';
  
  public $jobDir;
  protected $masterConfigType = GoogleCloudMlV1ReplicaConfig::class;
  protected $masterConfigDataType = '';
  
  public $masterType;
  
  public $network;
  
  public $packageUris;
  protected $parameterServerConfigType = GoogleCloudMlV1ReplicaConfig::class;
  protected $parameterServerConfigDataType = '';
  
  public $parameterServerCount;
  
  public $parameterServerType;
  
  public $pythonModule;
  
  public $pythonVersion;
  
  public $region;
  
  public $runtimeVersion;
  
  public $scaleTier;
  protected $schedulingType = GoogleCloudMlV1Scheduling::class;
  protected $schedulingDataType = '';
  
  public $serviceAccount;
  
  public $useChiefInTfConfig;
  protected $workerConfigType = GoogleCloudMlV1ReplicaConfig::class;
  protected $workerConfigDataType = '';
  
  public $workerCount;
  
  public $workerType;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setEnableWebAccess($enableWebAccess)
  {
    $this->enableWebAccess = $enableWebAccess;
  }
  
  public function getEnableWebAccess()
  {
    return $this->enableWebAccess;
  }
  
  public function setEncryptionConfig(GoogleCloudMlV1EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEvaluatorConfig(GoogleCloudMlV1ReplicaConfig $evaluatorConfig)
  {
    $this->evaluatorConfig = $evaluatorConfig;
  }
  
  public function getEvaluatorConfig()
  {
    return $this->evaluatorConfig;
  }
  
  public function setEvaluatorCount($evaluatorCount)
  {
    $this->evaluatorCount = $evaluatorCount;
  }
  
  public function getEvaluatorCount()
  {
    return $this->evaluatorCount;
  }
  
  public function setEvaluatorType($evaluatorType)
  {
    $this->evaluatorType = $evaluatorType;
  }
  
  public function getEvaluatorType()
  {
    return $this->evaluatorType;
  }
  
  public function setHyperparameters(GoogleCloudMlV1HyperparameterSpec $hyperparameters)
  {
    $this->hyperparameters = $hyperparameters;
  }
  
  public function getHyperparameters()
  {
    return $this->hyperparameters;
  }
  
  public function setJobDir($jobDir)
  {
    $this->jobDir = $jobDir;
  }
  
  public function getJobDir()
  {
    return $this->jobDir;
  }
  
  public function setMasterConfig(GoogleCloudMlV1ReplicaConfig $masterConfig)
  {
    $this->masterConfig = $masterConfig;
  }
  
  public function getMasterConfig()
  {
    return $this->masterConfig;
  }
  
  public function setMasterType($masterType)
  {
    $this->masterType = $masterType;
  }
  
  public function getMasterType()
  {
    return $this->masterType;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPackageUris($packageUris)
  {
    $this->packageUris = $packageUris;
  }
  
  public function getPackageUris()
  {
    return $this->packageUris;
  }
  
  public function setParameterServerConfig(GoogleCloudMlV1ReplicaConfig $parameterServerConfig)
  {
    $this->parameterServerConfig = $parameterServerConfig;
  }
  
  public function getParameterServerConfig()
  {
    return $this->parameterServerConfig;
  }
  
  public function setParameterServerCount($parameterServerCount)
  {
    $this->parameterServerCount = $parameterServerCount;
  }
  
  public function getParameterServerCount()
  {
    return $this->parameterServerCount;
  }
  
  public function setParameterServerType($parameterServerType)
  {
    $this->parameterServerType = $parameterServerType;
  }
  
  public function getParameterServerType()
  {
    return $this->parameterServerType;
  }
  
  public function setPythonModule($pythonModule)
  {
    $this->pythonModule = $pythonModule;
  }
  
  public function getPythonModule()
  {
    return $this->pythonModule;
  }
  
  public function setPythonVersion($pythonVersion)
  {
    $this->pythonVersion = $pythonVersion;
  }
  
  public function getPythonVersion()
  {
    return $this->pythonVersion;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
  
  public function setScaleTier($scaleTier)
  {
    $this->scaleTier = $scaleTier;
  }
  
  public function getScaleTier()
  {
    return $this->scaleTier;
  }
  
  public function setScheduling(GoogleCloudMlV1Scheduling $scheduling)
  {
    $this->scheduling = $scheduling;
  }
  
  public function getScheduling()
  {
    return $this->scheduling;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUseChiefInTfConfig($useChiefInTfConfig)
  {
    $this->useChiefInTfConfig = $useChiefInTfConfig;
  }
  
  public function getUseChiefInTfConfig()
  {
    return $this->useChiefInTfConfig;
  }
  
  public function setWorkerConfig(GoogleCloudMlV1ReplicaConfig $workerConfig)
  {
    $this->workerConfig = $workerConfig;
  }
  
  public function getWorkerConfig()
  {
    return $this->workerConfig;
  }
  
  public function setWorkerCount($workerCount)
  {
    $this->workerCount = $workerCount;
  }
  
  public function getWorkerCount()
  {
    return $this->workerCount;
  }
  
  public function setWorkerType($workerType)
  {
    $this->workerType = $workerType;
  }
  
  public function getWorkerType()
  {
    return $this->workerType;
  }
}


class_alias(GoogleCloudMlV1TrainingInput::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1TrainingInput');
