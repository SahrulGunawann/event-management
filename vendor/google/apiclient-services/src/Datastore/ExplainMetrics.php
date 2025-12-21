<?php


namespace Google\Service\Datastore;

class ExplainMetrics extends \Google\Model
{
  protected $executionStatsType = ExecutionStats::class;
  protected $executionStatsDataType = '';
  protected $planSummaryType = PlanSummary::class;
  protected $planSummaryDataType = '';

  
  public function setExecutionStats(ExecutionStats $executionStats)
  {
    $this->executionStats = $executionStats;
  }
  
  public function getExecutionStats()
  {
    return $this->executionStats;
  }
  
  public function setPlanSummary(PlanSummary $planSummary)
  {
    $this->planSummary = $planSummary;
  }
  
  public function getPlanSummary()
  {
    return $this->planSummary;
  }
}


class_alias(ExplainMetrics::class, 'Google_Service_Datastore_ExplainMetrics');
