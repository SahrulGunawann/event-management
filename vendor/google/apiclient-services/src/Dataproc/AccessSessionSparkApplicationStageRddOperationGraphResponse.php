<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationStageRddOperationGraphResponse extends \Google\Model
{
  protected $rddOperationGraphType = RddOperationGraph::class;
  protected $rddOperationGraphDataType = '';

  
  public function setRddOperationGraph(RddOperationGraph $rddOperationGraph)
  {
    $this->rddOperationGraph = $rddOperationGraph;
  }
  
  public function getRddOperationGraph()
  {
    return $this->rddOperationGraph;
  }
}


class_alias(AccessSessionSparkApplicationStageRddOperationGraphResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationStageRddOperationGraphResponse');
