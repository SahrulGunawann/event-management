<?php


namespace Google\Service\Compute;

class NetworkEndpointGroup extends \Google\Model
{
  
  public const NETWORK_ENDPOINT_TYPE_GCE_VM_IP = 'GCE_VM_IP';
  
  public const NETWORK_ENDPOINT_TYPE_GCE_VM_IP_PORT = 'GCE_VM_IP_PORT';
  
  public const NETWORK_ENDPOINT_TYPE_GCE_VM_IP_PORTMAP = 'GCE_VM_IP_PORTMAP';
  
  public const NETWORK_ENDPOINT_TYPE_INTERNET_FQDN_PORT = 'INTERNET_FQDN_PORT';
  
  public const NETWORK_ENDPOINT_TYPE_INTERNET_IP_PORT = 'INTERNET_IP_PORT';
  
  public const NETWORK_ENDPOINT_TYPE_NON_GCP_PRIVATE_IP_PORT = 'NON_GCP_PRIVATE_IP_PORT';
  
  public const NETWORK_ENDPOINT_TYPE_PRIVATE_SERVICE_CONNECT = 'PRIVATE_SERVICE_CONNECT';
  
  public const NETWORK_ENDPOINT_TYPE_SERVERLESS = 'SERVERLESS';
  
  public $annotations;
  protected $appEngineType = NetworkEndpointGroupAppEngine::class;
  protected $appEngineDataType = '';
  protected $cloudFunctionType = NetworkEndpointGroupCloudFunction::class;
  protected $cloudFunctionDataType = '';
  protected $cloudRunType = NetworkEndpointGroupCloudRun::class;
  protected $cloudRunDataType = '';
  
  public $creationTimestamp;
  
  public $defaultPort;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $network;
  
  public $networkEndpointType;
  protected $pscDataType = NetworkEndpointGroupPscData::class;
  protected $pscDataDataType = '';
  
  public $pscTargetService;
  
  public $region;
  
  public $selfLink;
  
  public $size;
  
  public $subnetwork;
  
  public $zone;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAppEngine(NetworkEndpointGroupAppEngine $appEngine)
  {
    $this->appEngine = $appEngine;
  }
  
  public function getAppEngine()
  {
    return $this->appEngine;
  }
  
  public function setCloudFunction(NetworkEndpointGroupCloudFunction $cloudFunction)
  {
    $this->cloudFunction = $cloudFunction;
  }
  
  public function getCloudFunction()
  {
    return $this->cloudFunction;
  }
  
  public function setCloudRun(NetworkEndpointGroupCloudRun $cloudRun)
  {
    $this->cloudRun = $cloudRun;
  }
  
  public function getCloudRun()
  {
    return $this->cloudRun;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDefaultPort($defaultPort)
  {
    $this->defaultPort = $defaultPort;
  }
  
  public function getDefaultPort()
  {
    return $this->defaultPort;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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
  
  public function setNetworkEndpointType($networkEndpointType)
  {
    $this->networkEndpointType = $networkEndpointType;
  }
  
  public function getNetworkEndpointType()
  {
    return $this->networkEndpointType;
  }
  
  public function setPscData(NetworkEndpointGroupPscData $pscData)
  {
    $this->pscData = $pscData;
  }
  
  public function getPscData()
  {
    return $this->pscData;
  }
  
  public function setPscTargetService($pscTargetService)
  {
    $this->pscTargetService = $pscTargetService;
  }
  
  public function getPscTargetService()
  {
    return $this->pscTargetService;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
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


class_alias(NetworkEndpointGroup::class, 'Google_Service_Compute_NetworkEndpointGroup');
