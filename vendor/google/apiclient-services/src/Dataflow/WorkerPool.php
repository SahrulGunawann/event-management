<?php


namespace Google\Service\Dataflow;

class WorkerPool extends \Google\Collection
{
  
  public const DEFAULT_PACKAGE_SET_DEFAULT_PACKAGE_SET_UNKNOWN = 'DEFAULT_PACKAGE_SET_UNKNOWN';
  
  public const DEFAULT_PACKAGE_SET_DEFAULT_PACKAGE_SET_NONE = 'DEFAULT_PACKAGE_SET_NONE';
  
  public const DEFAULT_PACKAGE_SET_DEFAULT_PACKAGE_SET_JAVA = 'DEFAULT_PACKAGE_SET_JAVA';
  
  public const DEFAULT_PACKAGE_SET_DEFAULT_PACKAGE_SET_PYTHON = 'DEFAULT_PACKAGE_SET_PYTHON';
  
  public const IP_CONFIGURATION_WORKER_IP_UNSPECIFIED = 'WORKER_IP_UNSPECIFIED';
  
  public const IP_CONFIGURATION_WORKER_IP_PUBLIC = 'WORKER_IP_PUBLIC';
  
  public const IP_CONFIGURATION_WORKER_IP_PRIVATE = 'WORKER_IP_PRIVATE';
  
  public const TEARDOWN_POLICY_TEARDOWN_POLICY_UNKNOWN = 'TEARDOWN_POLICY_UNKNOWN';
  
  public const TEARDOWN_POLICY_TEARDOWN_ALWAYS = 'TEARDOWN_ALWAYS';
  
  public const TEARDOWN_POLICY_TEARDOWN_ON_SUCCESS = 'TEARDOWN_ON_SUCCESS';
  
  public const TEARDOWN_POLICY_TEARDOWN_NEVER = 'TEARDOWN_NEVER';
  protected $collection_key = 'sdkHarnessContainerImages';
  protected $autoscalingSettingsType = AutoscalingSettings::class;
  protected $autoscalingSettingsDataType = '';
  protected $dataDisksType = Disk::class;
  protected $dataDisksDataType = 'array';
  
  public $defaultPackageSet;
  
  public $diskSizeGb;
  
  public $diskSourceImage;
  
  public $diskType;
  
  public $ipConfiguration;
  
  public $kind;
  
  public $machineType;
  
  public $metadata;
  
  public $network;
  
  public $numThreadsPerWorker;
  
  public $numWorkers;
  
  public $onHostMaintenance;
  protected $packagesType = Package::class;
  protected $packagesDataType = 'array';
  
  public $poolArgs;
  protected $sdkHarnessContainerImagesType = SdkHarnessContainerImage::class;
  protected $sdkHarnessContainerImagesDataType = 'array';
  
  public $subnetwork;
  protected $taskrunnerSettingsType = TaskRunnerSettings::class;
  protected $taskrunnerSettingsDataType = '';
  
  public $teardownPolicy;
  
  public $workerHarnessContainerImage;
  
  public $zone;

  
  public function setAutoscalingSettings(AutoscalingSettings $autoscalingSettings)
  {
    $this->autoscalingSettings = $autoscalingSettings;
  }
  
  public function getAutoscalingSettings()
  {
    return $this->autoscalingSettings;
  }
  
  public function setDataDisks($dataDisks)
  {
    $this->dataDisks = $dataDisks;
  }
  
  public function getDataDisks()
  {
    return $this->dataDisks;
  }
  
  public function setDefaultPackageSet($defaultPackageSet)
  {
    $this->defaultPackageSet = $defaultPackageSet;
  }
  
  public function getDefaultPackageSet()
  {
    return $this->defaultPackageSet;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskSourceImage($diskSourceImage)
  {
    $this->diskSourceImage = $diskSourceImage;
  }
  
  public function getDiskSourceImage()
  {
    return $this->diskSourceImage;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setIpConfiguration($ipConfiguration)
  {
    $this->ipConfiguration = $ipConfiguration;
  }
  
  public function getIpConfiguration()
  {
    return $this->ipConfiguration;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNumThreadsPerWorker($numThreadsPerWorker)
  {
    $this->numThreadsPerWorker = $numThreadsPerWorker;
  }
  
  public function getNumThreadsPerWorker()
  {
    return $this->numThreadsPerWorker;
  }
  
  public function setNumWorkers($numWorkers)
  {
    $this->numWorkers = $numWorkers;
  }
  
  public function getNumWorkers()
  {
    return $this->numWorkers;
  }
  
  public function setOnHostMaintenance($onHostMaintenance)
  {
    $this->onHostMaintenance = $onHostMaintenance;
  }
  
  public function getOnHostMaintenance()
  {
    return $this->onHostMaintenance;
  }
  
  public function setPackages($packages)
  {
    $this->packages = $packages;
  }
  
  public function getPackages()
  {
    return $this->packages;
  }
  
  public function setPoolArgs($poolArgs)
  {
    $this->poolArgs = $poolArgs;
  }
  
  public function getPoolArgs()
  {
    return $this->poolArgs;
  }
  
  public function setSdkHarnessContainerImages($sdkHarnessContainerImages)
  {
    $this->sdkHarnessContainerImages = $sdkHarnessContainerImages;
  }
  
  public function getSdkHarnessContainerImages()
  {
    return $this->sdkHarnessContainerImages;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTaskrunnerSettings(TaskRunnerSettings $taskrunnerSettings)
  {
    $this->taskrunnerSettings = $taskrunnerSettings;
  }
  
  public function getTaskrunnerSettings()
  {
    return $this->taskrunnerSettings;
  }
  
  public function setTeardownPolicy($teardownPolicy)
  {
    $this->teardownPolicy = $teardownPolicy;
  }
  
  public function getTeardownPolicy()
  {
    return $this->teardownPolicy;
  }
  
  public function setWorkerHarnessContainerImage($workerHarnessContainerImage)
  {
    $this->workerHarnessContainerImage = $workerHarnessContainerImage;
  }
  
  public function getWorkerHarnessContainerImage()
  {
    return $this->workerHarnessContainerImage;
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


class_alias(WorkerPool::class, 'Google_Service_Dataflow_WorkerPool');
