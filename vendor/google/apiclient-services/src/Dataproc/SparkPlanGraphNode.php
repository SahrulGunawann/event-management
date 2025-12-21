<?php


namespace Google\Service\Dataproc;

class SparkPlanGraphNode extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $desc;
  protected $metricsType = SqlPlanMetric::class;
  protected $metricsDataType = 'array';
  
  public $name;
  
  public $sparkPlanGraphNodeId;

  
  public function setDesc($desc)
  {
    $this->desc = $desc;
  }
  
  public function getDesc()
  {
    return $this->desc;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSparkPlanGraphNodeId($sparkPlanGraphNodeId)
  {
    $this->sparkPlanGraphNodeId = $sparkPlanGraphNodeId;
  }
  
  public function getSparkPlanGraphNodeId()
  {
    return $this->sparkPlanGraphNodeId;
  }
}


class_alias(SparkPlanGraphNode::class, 'Google_Service_Dataproc_SparkPlanGraphNode');
