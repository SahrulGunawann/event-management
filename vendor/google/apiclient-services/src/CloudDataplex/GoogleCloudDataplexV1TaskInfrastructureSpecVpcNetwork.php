<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskInfrastructureSpecVpcNetwork extends \Google\Collection
{
  protected $collection_key = 'networkTags';
  
  public $network;
  
  public $networkTags;
  
  public $subNetwork;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setSubNetwork($subNetwork)
  {
    $this->subNetwork = $subNetwork;
  }
  
  public function getSubNetwork()
  {
    return $this->subNetwork;
  }
}


class_alias(GoogleCloudDataplexV1TaskInfrastructureSpecVpcNetwork::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskInfrastructureSpecVpcNetwork');
