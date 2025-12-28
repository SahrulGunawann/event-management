<?php


namespace Google\Service\Spanner;

class QueryPlan extends \Google\Collection
{
  protected $collection_key = 'planNodes';
  protected $planNodesType = PlanNode::class;
  protected $planNodesDataType = 'array';
  protected $queryAdviceType = QueryAdvisorResult::class;
  protected $queryAdviceDataType = '';

  
  public function setPlanNodes($planNodes)
  {
    $this->planNodes = $planNodes;
  }
  
  public function getPlanNodes()
  {
    return $this->planNodes;
  }
  
  public function setQueryAdvice(QueryAdvisorResult $queryAdvice)
  {
    $this->queryAdvice = $queryAdvice;
  }
  
  public function getQueryAdvice()
  {
    return $this->queryAdvice;
  }
}


class_alias(QueryPlan::class, 'Google_Service_Spanner_QueryPlan');
