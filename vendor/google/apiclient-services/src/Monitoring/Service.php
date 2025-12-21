<?php


namespace Google\Service\Monitoring;

class Service extends \Google\Model
{
  protected $appEngineType = AppEngine::class;
  protected $appEngineDataType = '';
  protected $basicServiceType = BasicService::class;
  protected $basicServiceDataType = '';
  protected $cloudEndpointsType = CloudEndpoints::class;
  protected $cloudEndpointsDataType = '';
  protected $cloudRunType = CloudRun::class;
  protected $cloudRunDataType = '';
  protected $clusterIstioType = ClusterIstio::class;
  protected $clusterIstioDataType = '';
  protected $customType = Custom::class;
  protected $customDataType = '';
  
  public $displayName;
  protected $gkeNamespaceType = GkeNamespace::class;
  protected $gkeNamespaceDataType = '';
  protected $gkeServiceType = GkeService::class;
  protected $gkeServiceDataType = '';
  protected $gkeWorkloadType = GkeWorkload::class;
  protected $gkeWorkloadDataType = '';
  protected $istioCanonicalServiceType = IstioCanonicalService::class;
  protected $istioCanonicalServiceDataType = '';
  protected $meshIstioType = MeshIstio::class;
  protected $meshIstioDataType = '';
  
  public $name;
  protected $telemetryType = Telemetry::class;
  protected $telemetryDataType = '';
  
  public $userLabels;

  
  public function setAppEngine(AppEngine $appEngine)
  {
    $this->appEngine = $appEngine;
  }
  
  public function getAppEngine()
  {
    return $this->appEngine;
  }
  
  public function setBasicService(BasicService $basicService)
  {
    $this->basicService = $basicService;
  }
  
  public function getBasicService()
  {
    return $this->basicService;
  }
  
  public function setCloudEndpoints(CloudEndpoints $cloudEndpoints)
  {
    $this->cloudEndpoints = $cloudEndpoints;
  }
  
  public function getCloudEndpoints()
  {
    return $this->cloudEndpoints;
  }
  
  public function setCloudRun(CloudRun $cloudRun)
  {
    $this->cloudRun = $cloudRun;
  }
  
  public function getCloudRun()
  {
    return $this->cloudRun;
  }
  
  public function setClusterIstio(ClusterIstio $clusterIstio)
  {
    $this->clusterIstio = $clusterIstio;
  }
  
  public function getClusterIstio()
  {
    return $this->clusterIstio;
  }
  
  public function setCustom(Custom $custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGkeNamespace(GkeNamespace $gkeNamespace)
  {
    $this->gkeNamespace = $gkeNamespace;
  }
  
  public function getGkeNamespace()
  {
    return $this->gkeNamespace;
  }
  
  public function setGkeService(GkeService $gkeService)
  {
    $this->gkeService = $gkeService;
  }
  
  public function getGkeService()
  {
    return $this->gkeService;
  }
  
  public function setGkeWorkload(GkeWorkload $gkeWorkload)
  {
    $this->gkeWorkload = $gkeWorkload;
  }
  
  public function getGkeWorkload()
  {
    return $this->gkeWorkload;
  }
  
  public function setIstioCanonicalService(IstioCanonicalService $istioCanonicalService)
  {
    $this->istioCanonicalService = $istioCanonicalService;
  }
  
  public function getIstioCanonicalService()
  {
    return $this->istioCanonicalService;
  }
  
  public function setMeshIstio(MeshIstio $meshIstio)
  {
    $this->meshIstio = $meshIstio;
  }
  
  public function getMeshIstio()
  {
    return $this->meshIstio;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTelemetry(Telemetry $telemetry)
  {
    $this->telemetry = $telemetry;
  }
  
  public function getTelemetry()
  {
    return $this->telemetry;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(Service::class, 'Google_Service_Monitoring_Service');
