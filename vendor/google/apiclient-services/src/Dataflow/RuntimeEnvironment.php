<?php


namespace Google\Service\Dataflow;

class RuntimeEnvironment extends \Google\Collection
{
  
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
  
  public $bypassTempDirValidation;
  
  public $diskSizeGb;
  
  public $enableStreamingEngine;
  
  public $ipConfiguration;
  
  public $kmsKeyName;
  
  public $machineType;
  
  public $maxWorkers;
  
  public $network;
  
  public $numWorkers;
  
  public $serviceAccountEmail;
  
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
  
  public function setBypassTempDirValidation($bypassTempDirValidation)
  {
    $this->bypassTempDirValidation = $bypassTempDirValidation;
  }
  
  public function getBypassTempDirValidation()
  {
    return $this->bypassTempDirValidation;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setEnableStreamingEngine($enableStreamingEngine)
  {
    $this->enableStreamingEngine = $enableStreamingEngine;
  }
  
  public function getEnableStreamingEngine()
  {
    return $this->enableStreamingEngine;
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
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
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


class_alias(RuntimeEnvironment::class, 'Google_Service_Dataflow_RuntimeEnvironment');
