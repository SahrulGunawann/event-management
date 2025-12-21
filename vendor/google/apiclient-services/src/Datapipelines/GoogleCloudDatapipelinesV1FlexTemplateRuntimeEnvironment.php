<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1FlexTemplateRuntimeEnvironment extends \Google\Collection
{
  
  public const FLEXRS_GOAL_FLEXRS_UNSPECIFIED = 'FLEXRS_UNSPECIFIED';
  
  public const FLEXRS_GOAL_FLEXRS_SPEED_OPTIMIZED = 'FLEXRS_SPEED_OPTIMIZED';
  
  public const FLEXRS_GOAL_FLEXRS_COST_OPTIMIZED = 'FLEXRS_COST_OPTIMIZED';
  
  public const IP_CONFIGURATION_WORKER_IP_UNSPECIFIED = 'WORKER_IP_UNSPECIFIED';
  
  public const IP_CONFIGURATION_WORKER_IP_PUBLIC = 'WORKER_IP_PUBLIC';
  
  public const IP_CONFIGURATION_WORKER_IP_PRIVATE = 'WORKER_IP_PRIVATE';
  protected $collection_key = 'additionalExperiments';
  
  public $additionalExperiments;
  
  public $additionalUserLabels;
  
  public $enableStreamingEngine;
  
  public $flexrsGoal;
  
  public $ipConfiguration;
  
  public $kmsKeyName;
  
  public $machineType;
  
  public $maxWorkers;
  
  public $network;
  
  public $numWorkers;
  
  public $serviceAccountEmail;
  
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
  
  public function setAdditionalUserLabels($additionalUserLabels)
  {
    $this->additionalUserLabels = $additionalUserLabels;
  }
  
  public function getAdditionalUserLabels()
  {
    return $this->additionalUserLabels;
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


class_alias(GoogleCloudDatapipelinesV1FlexTemplateRuntimeEnvironment::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1FlexTemplateRuntimeEnvironment');
