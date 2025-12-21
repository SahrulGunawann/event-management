<?php


namespace Google\Service\Dataproc;

class RddOperationGraph extends \Google\Collection
{
  protected $collection_key = 'outgoingEdges';
  protected $edgesType = RddOperationEdge::class;
  protected $edgesDataType = 'array';
  protected $incomingEdgesType = RddOperationEdge::class;
  protected $incomingEdgesDataType = 'array';
  protected $outgoingEdgesType = RddOperationEdge::class;
  protected $outgoingEdgesDataType = 'array';
  protected $rootClusterType = RddOperationCluster::class;
  protected $rootClusterDataType = '';
  
  public $stageId;

  
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  
  public function getEdges()
  {
    return $this->edges;
  }
  
  public function setIncomingEdges($incomingEdges)
  {
    $this->incomingEdges = $incomingEdges;
  }
  
  public function getIncomingEdges()
  {
    return $this->incomingEdges;
  }
  
  public function setOutgoingEdges($outgoingEdges)
  {
    $this->outgoingEdges = $outgoingEdges;
  }
  
  public function getOutgoingEdges()
  {
    return $this->outgoingEdges;
  }
  
  public function setRootCluster(RddOperationCluster $rootCluster)
  {
    $this->rootCluster = $rootCluster;
  }
  
  public function getRootCluster()
  {
    return $this->rootCluster;
  }
  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
}


class_alias(RddOperationGraph::class, 'Google_Service_Dataproc_RddOperationGraph');
