<?php


namespace Google\Service\Dataproc;

class SparkPlanGraphNodeWrapper extends \Google\Model
{
  protected $clusterType = SparkPlanGraphCluster::class;
  protected $clusterDataType = '';
  protected $nodeType = SparkPlanGraphNode::class;
  protected $nodeDataType = '';

  
  public function setCluster(SparkPlanGraphCluster $cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setNode(SparkPlanGraphNode $node)
  {
    $this->node = $node;
  }
  
  public function getNode()
  {
    return $this->node;
  }
}


class_alias(SparkPlanGraphNodeWrapper::class, 'Google_Service_Dataproc_SparkPlanGraphNodeWrapper');
