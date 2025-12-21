<?php


namespace Google\Service\Dataproc;

class SparkPlanGraphCluster extends \Google\Collection
{
  protected $collection_key = 'nodes';
  
  public $desc;
  protected $metricsType = SqlPlanMetric::class;
  protected $metricsDataType = 'array';
  
  public $name;
  protected $nodesType = SparkPlanGraphNodeWrapper::class;
  protected $nodesDataType = 'array';
  
  public $sparkPlanGraphClusterId;

  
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
  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setSparkPlanGraphClusterId($sparkPlanGraphClusterId)
  {
    $this->sparkPlanGraphClusterId = $sparkPlanGraphClusterId;
  }
  
  public function getSparkPlanGraphClusterId()
  {
    return $this->sparkPlanGraphClusterId;
  }
}


class_alias(SparkPlanGraphCluster::class, 'Google_Service_Dataproc_SparkPlanGraphCluster');
