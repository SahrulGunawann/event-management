<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationSqlSparkPlanGraphResponse extends \Google\Model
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


class_alias(AccessSessionSparkApplicationSqlSparkPlanGraphResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationSqlSparkPlanGraphResponse');
