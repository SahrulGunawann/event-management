<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomJobSpec extends \Google\Collection
{
  protected $collection_key = 'workerPoolSpecs';
  protected $baseOutputDirectoryType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $baseOutputDirectoryDataType = '';
  
  public $enableDashboardAccess;
  
  public $enableWebAccess;
  
  public $experiment;
  
  public $experimentRun;
  
  public $models;
  
  public $network;
  
  public $persistentResourceId;
  
  public $protectedArtifactLocationId;
  protected $pscInterfaceConfigType = GoogleCloudAiplatformV1PscInterfaceConfig::class;
  protected $pscInterfaceConfigDataType = '';
  
  public $reservedIpRanges;
  protected $schedulingType = GoogleCloudAiplatformV1Scheduling::class;
  protected $schedulingDataType = '';
  
  public $serviceAccount;
  
  public $tensorboard;
  protected $workerPoolSpecsType = GoogleCloudAiplatformV1WorkerPoolSpec::class;
  protected $workerPoolSpecsDataType = 'array';

  
  public function setBaseOutputDirectory(GoogleCloudAiplatformV1GcsDestination $baseOutputDirectory)
  {
    $this->baseOutputDirectory = $baseOutputDirectory;
  }
  
  public function getBaseOutputDirectory()
  {
    return $this->baseOutputDirectory;
  }
  
  public function setEnableDashboardAccess($enableDashboardAccess)
  {
    $this->enableDashboardAccess = $enableDashboardAccess;
  }
  
  public function getEnableDashboardAccess()
  {
    return $this->enableDashboardAccess;
  }
  
  public function setEnableWebAccess($enableWebAccess)
  {
    $this->enableWebAccess = $enableWebAccess;
  }
  
  public function getEnableWebAccess()
  {
    return $this->enableWebAccess;
  }
  
  public function setExperiment($experiment)
  {
    $this->experiment = $experiment;
  }
  
  public function getExperiment()
  {
    return $this->experiment;
  }
  
  public function setExperimentRun($experimentRun)
  {
    $this->experimentRun = $experimentRun;
  }
  
  public function getExperimentRun()
  {
    return $this->experimentRun;
  }
  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPersistentResourceId($persistentResourceId)
  {
    $this->persistentResourceId = $persistentResourceId;
  }
  
  public function getPersistentResourceId()
  {
    return $this->persistentResourceId;
  }
  
  public function setProtectedArtifactLocationId($protectedArtifactLocationId)
  {
    $this->protectedArtifactLocationId = $protectedArtifactLocationId;
  }
  
  public function getProtectedArtifactLocationId()
  {
    return $this->protectedArtifactLocationId;
  }
  
  public function setPscInterfaceConfig(GoogleCloudAiplatformV1PscInterfaceConfig $pscInterfaceConfig)
  {
    $this->pscInterfaceConfig = $pscInterfaceConfig;
  }
  
  public function getPscInterfaceConfig()
  {
    return $this->pscInterfaceConfig;
  }
  
  public function setReservedIpRanges($reservedIpRanges)
  {
    $this->reservedIpRanges = $reservedIpRanges;
  }
  
  public function getReservedIpRanges()
  {
    return $this->reservedIpRanges;
  }
  
  public function setScheduling(GoogleCloudAiplatformV1Scheduling $scheduling)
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
  
  public function setTensorboard($tensorboard)
  {
    $this->tensorboard = $tensorboard;
  }
  
  public function getTensorboard()
  {
    return $this->tensorboard;
  }
  
  public function setWorkerPoolSpecs($workerPoolSpecs)
  {
    $this->workerPoolSpecs = $workerPoolSpecs;
  }
  
  public function getWorkerPoolSpecs()
  {
    return $this->workerPoolSpecs;
  }
}


class_alias(GoogleCloudAiplatformV1CustomJobSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomJobSpec');
