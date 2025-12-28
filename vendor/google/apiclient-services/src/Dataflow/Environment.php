<?php


namespace Google\Service\Dataflow;

class Environment extends \Google\Collection
{
  
  public const FLEX_RESOURCE_SCHEDULING_GOAL_FLEXRS_UNSPECIFIED = 'FLEXRS_UNSPECIFIED';
  
  public const FLEX_RESOURCE_SCHEDULING_GOAL_FLEXRS_SPEED_OPTIMIZED = 'FLEXRS_SPEED_OPTIMIZED';
  
  public const FLEX_RESOURCE_SCHEDULING_GOAL_FLEXRS_COST_OPTIMIZED = 'FLEXRS_COST_OPTIMIZED';
  
  public const SHUFFLE_MODE_SHUFFLE_MODE_UNSPECIFIED = 'SHUFFLE_MODE_UNSPECIFIED';
  
  public const SHUFFLE_MODE_VM_BASED = 'VM_BASED';
  
  public const SHUFFLE_MODE_SERVICE_BASED = 'SERVICE_BASED';
  
  public const STREAMING_MODE_STREAMING_MODE_UNSPECIFIED = 'STREAMING_MODE_UNSPECIFIED';
  
  public const STREAMING_MODE_STREAMING_MODE_EXACTLY_ONCE = 'STREAMING_MODE_EXACTLY_ONCE';
  
  public const STREAMING_MODE_STREAMING_MODE_AT_LEAST_ONCE = 'STREAMING_MODE_AT_LEAST_ONCE';
  protected $collection_key = 'workerPools';
  
  public $clusterManagerApiService;
  
  public $dataset;
  protected $debugOptionsType = DebugOptions::class;
  protected $debugOptionsDataType = '';
  
  public $experiments;
  
  public $flexResourceSchedulingGoal;
  
  public $internalExperiments;
  
  public $sdkPipelineOptions;
  
  public $serviceAccountEmail;
  
  public $serviceKmsKeyName;
  
  public $serviceOptions;
  
  public $shuffleMode;
  
  public $streamingMode;
  
  public $tempStoragePrefix;
  
  public $usePublicIps;
  
  public $useStreamingEngineResourceBasedBilling;
  
  public $userAgent;
  
  public $version;
  protected $workerPoolsType = WorkerPool::class;
  protected $workerPoolsDataType = 'array';
  
  public $workerRegion;
  
  public $workerZone;

  
  public function setClusterManagerApiService($clusterManagerApiService)
  {
    $this->clusterManagerApiService = $clusterManagerApiService;
  }
  
  public function getClusterManagerApiService()
  {
    return $this->clusterManagerApiService;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setDebugOptions(DebugOptions $debugOptions)
  {
    $this->debugOptions = $debugOptions;
  }
  
  public function getDebugOptions()
  {
    return $this->debugOptions;
  }
  
  public function setExperiments($experiments)
  {
    $this->experiments = $experiments;
  }
  
  public function getExperiments()
  {
    return $this->experiments;
  }
  
  public function setFlexResourceSchedulingGoal($flexResourceSchedulingGoal)
  {
    $this->flexResourceSchedulingGoal = $flexResourceSchedulingGoal;
  }
  
  public function getFlexResourceSchedulingGoal()
  {
    return $this->flexResourceSchedulingGoal;
  }
  
  public function setInternalExperiments($internalExperiments)
  {
    $this->internalExperiments = $internalExperiments;
  }
  
  public function getInternalExperiments()
  {
    return $this->internalExperiments;
  }
  
  public function setSdkPipelineOptions($sdkPipelineOptions)
  {
    $this->sdkPipelineOptions = $sdkPipelineOptions;
  }
  
  public function getSdkPipelineOptions()
  {
    return $this->sdkPipelineOptions;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setServiceKmsKeyName($serviceKmsKeyName)
  {
    $this->serviceKmsKeyName = $serviceKmsKeyName;
  }
  
  public function getServiceKmsKeyName()
  {
    return $this->serviceKmsKeyName;
  }
  
  public function setServiceOptions($serviceOptions)
  {
    $this->serviceOptions = $serviceOptions;
  }
  
  public function getServiceOptions()
  {
    return $this->serviceOptions;
  }
  
  public function setShuffleMode($shuffleMode)
  {
    $this->shuffleMode = $shuffleMode;
  }
  
  public function getShuffleMode()
  {
    return $this->shuffleMode;
  }
  
  public function setStreamingMode($streamingMode)
  {
    $this->streamingMode = $streamingMode;
  }
  
  public function getStreamingMode()
  {
    return $this->streamingMode;
  }
  
  public function setTempStoragePrefix($tempStoragePrefix)
  {
    $this->tempStoragePrefix = $tempStoragePrefix;
  }
  
  public function getTempStoragePrefix()
  {
    return $this->tempStoragePrefix;
  }
  
  public function setUsePublicIps($usePublicIps)
  {
    $this->usePublicIps = $usePublicIps;
  }
  
  public function getUsePublicIps()
  {
    return $this->usePublicIps;
  }
  
  public function setUseStreamingEngineResourceBasedBilling($useStreamingEngineResourceBasedBilling)
  {
    $this->useStreamingEngineResourceBasedBilling = $useStreamingEngineResourceBasedBilling;
  }
  
  public function getUseStreamingEngineResourceBasedBilling()
  {
    return $this->useStreamingEngineResourceBasedBilling;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setWorkerPools($workerPools)
  {
    $this->workerPools = $workerPools;
  }
  
  public function getWorkerPools()
  {
    return $this->workerPools;
  }
  
  public function setWorkerRegion($workerRegion)
  {
    $this->workerRegion = $workerRegion;
  }
  
  public function getWorkerRegion()
  {
    return $this->workerRegion;
  }
  
  public function setWorkerZone($workerZone)
  {
    $this->workerZone = $workerZone;
  }
  
  public function getWorkerZone()
  {
    return $this->workerZone;
  }
}


class_alias(Environment::class, 'Google_Service_Dataflow_Environment');
