<?php


namespace Google\Service\WorkloadManager;

class Cluster extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $nodes;
  
  public $witnessServer;

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setWitnessServer($witnessServer)
  {
    $this->witnessServer = $witnessServer;
  }
  
  public function getWitnessServer()
  {
    return $this->witnessServer;
  }
}


class_alias(Cluster::class, 'Google_Service_WorkloadManager_Cluster');
