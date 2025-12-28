<?php


namespace Google\Service\Firestore;

class ResultSetStats extends \Google\Model
{
  protected $queryPlanType = QueryPlan::class;
  protected $queryPlanDataType = '';
  
  public $queryStats;

  
  public function setQueryPlan(QueryPlan $queryPlan)
  {
    $this->queryPlan = $queryPlan;
  }
  
  public function getQueryPlan()
  {
    return $this->queryPlan;
  }
  
  public function setQueryStats($queryStats)
  {
    $this->queryStats = $queryStats;
  }
  
  public function getQueryStats()
  {
    return $this->queryStats;
  }
}


class_alias(ResultSetStats::class, 'Google_Service_Firestore_ResultSetStats');
