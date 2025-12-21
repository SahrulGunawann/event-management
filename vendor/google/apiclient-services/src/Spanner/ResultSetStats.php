<?php


namespace Google\Service\Spanner;

class ResultSetStats extends \Google\Model
{
  protected $queryPlanType = QueryPlan::class;
  protected $queryPlanDataType = '';
  
  public $queryStats;
  
  public $rowCountExact;
  
  public $rowCountLowerBound;

  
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
  
  public function setRowCountExact($rowCountExact)
  {
    $this->rowCountExact = $rowCountExact;
  }
  
  public function getRowCountExact()
  {
    return $this->rowCountExact;
  }
  
  public function setRowCountLowerBound($rowCountLowerBound)
  {
    $this->rowCountLowerBound = $rowCountLowerBound;
  }
  
  public function getRowCountLowerBound()
  {
    return $this->rowCountLowerBound;
  }
}


class_alias(ResultSetStats::class, 'Google_Service_Spanner_ResultSetStats');
