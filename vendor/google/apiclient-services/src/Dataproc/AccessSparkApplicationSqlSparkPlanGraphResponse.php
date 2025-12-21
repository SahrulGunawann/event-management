<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationSqlSparkPlanGraphResponse extends \Google\Model
{
  protected $sparkPlanGraphType = SparkPlanGraph::class;
  protected $sparkPlanGraphDataType = '';

  
  public function setSparkPlanGraph(SparkPlanGraph $sparkPlanGraph)
  {
    $this->sparkPlanGraph = $sparkPlanGraph;
  }
  
  public function getSparkPlanGraph()
  {
    return $this->sparkPlanGraph;
  }
}


class_alias(AccessSparkApplicationSqlSparkPlanGraphResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationSqlSparkPlanGraphResponse');
