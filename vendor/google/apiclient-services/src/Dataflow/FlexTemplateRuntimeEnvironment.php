<?php


namespace Google\Service\Dataflow;

class FlexTemplateRuntimeEnvironment extends \Google\Collection
{
  
  public const AUTOSCALING_ALGORITHM_AUTOSCALING_ALGORITHM_UNKNOWN = 'AUTOSCALING_ALGORITHM_UNKNOWN';
  
  public const AUTOSCALING_ALGORITHM_AUTOSCALING_ALGORITHM_NONE = 'AUTOSCALING_ALGORITHM_NONE';
  
  public const AUTOSCALING_ALGORITHM_AUTOSCALING_ALGORITHM_BASIC = 'AUTOSCALING_ALGORITHM_BASIC';
  
  public const FLEXRS_GOAL_FLEXRS_UNSPECIFIED = 'FLEXRS_UNSPECIFIED';
  
  public const FLEXRS_GOAL_FLEXRS_SPEED_OPTIMIZED = 'FLEXRS_SPEED_OPTIMIZED';
  
  public const FLEXRS_GOAL_FLEXRS_COST_OPTIMIZED = 'FLEXRS_COST_OPTIMIZED';
  
  public const IP_CONFIGURATION_WORKER_IP_UNSPECIFIED = 'WORKER_IP_UNSPECIFIED';
  
  public const IP_CONFIGURATION_WORKER_IP_PUBLIC = 'WORKER_IP_PUBLIC';
  
  public const IP_CONFIGURATION_WORKER_IP_PRIVATE = 'WORKER_IP_PRIVATE';
  
  public const STREAMING_MODE_STREAMING_MODE_UNSPECIFIED = 'STREAMING_MODE_UNSPECIFIED';
  
  public const STREAMING_MODE_STREAMING_MODE_EXACTLY_ONCE = 'STREAMING_MODE_EXACTLY_ONCE';
  
  public const STREAMING_MODE_STREAMING_MODE_AT_LEAST_ONCE = 'STREAMING_MODE_AT_LEAST_ONCE';
  protected $collection_key = 'additionalPipelineOptions';
  
  public $additionalExperiments;
  
  public $additionalPipelineOptions;
  
  public $additionalUserLabels;
  
  public $autoscalingAlgorithm;
  
  public $diskSizeGb;
  
  public $dumpHeapOnOom;
  
  public $enableLauncherVmSerialPortLogging;
  
  public $enableStreamingEngine;
  
  public $flexrsGoal;
  
  public $ipConfiguration;
  
  public $kmsKeyName;
  
  public $launcherMachineType;
  
  public $machineType;
  
  public $maxWorkers;
  
  public $network;
  
  public $numWorkers;
  
  public $saveHeapDumpsToGcsPath;
  
  public $sdkContainerImage;
  
  public $serviceAccountEmail;
  
  public $stagingLocation;
  
  public $streamingMode;
  
  public $subnetwork;
  
  public $tempLocation;
  
  public $workerRegion;
  
  public $workerZone;
  
  public $zone;

  
  public function setAdditionalExperiments($additionalExperiments)
  {
    $this->additionalExperiments = $additionalExperiments;
  }
  
  public function getAdditionalExperiments()
  {
    return $this->additionalExperiments;
  }
  
  public function setAdditionalPipelineOptions($additionalPipelineOptions)
  {
    $this->additionalPipelineOptions = $additionalPipelineOptions;
  }
  
  public function getAdditionalPipelineOptions()
  {
    return $this->additionalPipelineOptions;
  }
  
  public function setAdditionalUserLabels($additionalUserLabels)
  {
    $this->additionalUserLabels = $additionalUserLabels;
  }
  
  public function getAdditionalUserLabels()
  {
    return $this->additionalUserLabels;
  }
  
  public function setAutoscalingAlgorithm($autoscalingAlgorithm)
  {
    $this->autoscalingAlgorithm = $autoscalingAlgorithm;
  }
  
  public function getAutoscalingAlgorithm()
  {
    return $this->autoscalingAlgorithm;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDumpHeapOnOom($dumpHeapOnOom)
  {
    $this->dumpHeapOnOom = $dumpHeapOnOom;
  }
  
  public function getDumpHeapOnOom()
  {
    return $this->dumpHeapOnOom;
  }
  
  public function setEnableLauncherVmSerialPortLogging($enableLauncherVmSerialPortLogging)
  {
    $this->enableLauncherVmSerialPortLogging = $enableLauncherVmSerialPortLogging;
  }
  
  public function getEnableLauncherVmSerialPortLogging()
  {
    return $this->enableLauncherVmSerialPortLogging;
  }
  
  public function setEnableStreamingEngine($enableStreamingEngine)
  {
    $this->enableStreamingEngine = $enableStreamingEngine;
  }
  
  public function getEnableStreamingEngine()
  {
    return $this->enableStreamingEngine;
  }
  
  public function setFlexrsGoal($flexrsGoal)
  {
    $this->flexrsGoal = $flexrsGoal;
  }
  
  public function getFlexrsGoal()
  {
    return $this->flexrsGoal;
  }
  
  public function setIpConfiguration($ipConfiguration)
  {
    $this->ipConfiguration = $ipConfiguration;
  }
  
  public function getIpConfiguration()
  {
    return $this->ipConfiguration;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setLauncherMachineType($launcherMachineType)
  {
    $this->launcherMachineType = $launcherMachineType;
  }
  
  public function getLauncherMachineType()
  {
    return $this->launcherMachineType;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMaxWorkers($maxWorkers)
  {
    $this->maxWorkers = $maxWorkers;
  }
  
  public function getMaxWorkers()
  {
    return $this->maxWorkers;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNumWorkers($numWorkers)
  {
    $this->numWorkers = $numWorkers;
  }
  
  public function getNumWorkers()
  {
    return $this->numWorkers;
  }
  
  public function setSaveHeapDumpsToGcsPath($saveHeapDumpsToGcsPath)
  {
    $this->saveHeapDumpsToGcsPath = $saveHeapDumpsToGcsPath;
  }
  
  public function getSaveHeapDumpsToGcsPath()
  {
    return $this->saveHeapDumpsToGcsPath;
  }
  
  public function setSdkContainerImage($sdkContainerImage)
  {
    $this->sdkContainerImage = $sdkContainerImage;
  }
  
  public function getSdkContainerImage()
  {
    return $this->sdkContainerImage;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setStagingLocation($stagingLocation)
  {
    $this->stagingLocation = $stagingLocation;
  }
  
  public function getStagingLocation()
  {
    return $this->stagingLocation;
  }
  
  public function setStreamingMode($streamingMode)
  {
    $this->streamingMode = $streamingMode;
  }
  
  public function getStreamingMode()
  {
    return $this->streamingMode;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTempLocation($tempLocation)
  {
    $this->tempLocation = $tempLocation;
  }
  
  public function getTempLocation()
  {
    return $this->tempLocation;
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
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(FlexTemplateRuntimeEnvironment::class, 'Google_Service_Dataflow_FlexTemplateRuntimeEnvironment');
