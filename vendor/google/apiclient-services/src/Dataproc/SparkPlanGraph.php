<?php


namespace Google\Service\Dataproc;

class SparkPlanGraph extends \Google\Collection
{
  protected $collection_key = 'nodes';
  protected $edgesType = SparkPlanGraphEdge::class;
  protected $edgesDataType = 'array';
  
  public $executionId;
  protected $nodesType = SparkPlanGraphNodeWrapper::class;
  protected $nodesDataType = 'array';

  
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  
  public function getEdges()
  {
    return $this->edges;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(SparkPlanGraph::class, 'Google_Service_Dataproc_SparkPlanGraph');
