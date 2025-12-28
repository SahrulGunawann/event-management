<?php


namespace Google\Service\Eventarc;

class Destination extends \Google\Model
{
  
  public $cloudFunction;
  protected $cloudRunType = CloudRun::class;
  protected $cloudRunDataType = '';
  protected $gkeType = GKE::class;
  protected $gkeDataType = '';
  protected $httpEndpointType = HttpEndpoint::class;
  protected $httpEndpointDataType = '';
  protected $networkConfigType = NetworkConfig::class;
  protected $networkConfigDataType = '';
  
  public $workflow;

  
  public function setCloudFunction($cloudFunction)
  {
    $this->cloudFunction = $cloudFunction;
  }
  
  public function getCloudFunction()
  {
    return $this->cloudFunction;
  }
  
  public function setCloudRun(CloudRun $cloudRun)
  {
    $this->cloudRun = $cloudRun;
  }
  
  public function getCloudRun()
  {
    return $this->cloudRun;
  }
  
  public function setGke(GKE $gke)
  {
    $this->gke = $gke;
  }
  
  public function getGke()
  {
    return $this->gke;
  }
  
  public function setHttpEndpoint(HttpEndpoint $httpEndpoint)
  {
    $this->httpEndpoint = $httpEndpoint;
  }
  
  public function getHttpEndpoint()
  {
    return $this->httpEndpoint;
  }
  
  public function setNetworkConfig(NetworkConfig $networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setWorkflow($workflow)
  {
    $this->workflow = $workflow;
  }
  
  public function getWorkflow()
  {
    return $this->workflow;
  }
}


class_alias(Destination::class, 'Google_Service_Eventarc_Destination');
