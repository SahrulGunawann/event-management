<?php


namespace Google\Service\Dataproc;

class WorkflowGraph extends \Google\Collection
{
  protected $collection_key = 'nodes';
  protected $nodesType = WorkflowNode::class;
  protected $nodesDataType = 'array';

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(WorkflowGraph::class, 'Google_Service_Dataproc_WorkflowGraph');
