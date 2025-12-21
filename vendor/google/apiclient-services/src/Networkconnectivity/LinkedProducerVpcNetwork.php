<?php


namespace Google\Service\Networkconnectivity;

class LinkedProducerVpcNetwork extends \Google\Collection
{
  protected $collection_key = 'proposedIncludeExportRanges';
  
  public $excludeExportRanges;
  
  public $includeExportRanges;
  
  public $network;
  
  public $peering;
  
  public $producerNetwork;
  
  public $proposedExcludeExportRanges;
  
  public $proposedIncludeExportRanges;
  
  public $serviceConsumerVpcSpoke;

  
  public function setExcludeExportRanges($excludeExportRanges)
  {
    $this->excludeExportRanges = $excludeExportRanges;
  }
  
  public function getExcludeExportRanges()
  {
    return $this->excludeExportRanges;
  }
  
  public function setIncludeExportRanges($includeExportRanges)
  {
    $this->includeExportRanges = $includeExportRanges;
  }
  
  public function getIncludeExportRanges()
  {
    return $this->includeExportRanges;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPeering($peering)
  {
    $this->peering = $peering;
  }
  
  public function getPeering()
  {
    return $this->peering;
  }
  
  public function setProducerNetwork($producerNetwork)
  {
    $this->producerNetwork = $producerNetwork;
  }
  
  public function getProducerNetwork()
  {
    return $this->producerNetwork;
  }
  
  public function setProposedExcludeExportRanges($proposedExcludeExportRanges)
  {
    $this->proposedExcludeExportRanges = $proposedExcludeExportRanges;
  }
  
  public function getProposedExcludeExportRanges()
  {
    return $this->proposedExcludeExportRanges;
  }
  
  public function setProposedIncludeExportRanges($proposedIncludeExportRanges)
  {
    $this->proposedIncludeExportRanges = $proposedIncludeExportRanges;
  }
  
  public function getProposedIncludeExportRanges()
  {
    return $this->proposedIncludeExportRanges;
  }
  
  public function setServiceConsumerVpcSpoke($serviceConsumerVpcSpoke)
  {
    $this->serviceConsumerVpcSpoke = $serviceConsumerVpcSpoke;
  }
  
  public function getServiceConsumerVpcSpoke()
  {
    return $this->serviceConsumerVpcSpoke;
  }
}


class_alias(LinkedProducerVpcNetwork::class, 'Google_Service_Networkconnectivity_LinkedProducerVpcNetwork');
