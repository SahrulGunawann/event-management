<?php


namespace Google\Service\Bigquery;

class PerformanceInsights extends \Google\Collection
{
  protected $collection_key = 'stagePerformanceStandaloneInsights';
  
  public $avgPreviousExecutionMs;
  protected $stagePerformanceChangeInsightsType = StagePerformanceChangeInsight::class;
  protected $stagePerformanceChangeInsightsDataType = 'array';
  protected $stagePerformanceStandaloneInsightsType = StagePerformanceStandaloneInsight::class;
  protected $stagePerformanceStandaloneInsightsDataType = 'array';

  
  public function setAvgPreviousExecutionMs($avgPreviousExecutionMs)
  {
    $this->avgPreviousExecutionMs = $avgPreviousExecutionMs;
  }
  
  public function getAvgPreviousExecutionMs()
  {
    return $this->avgPreviousExecutionMs;
  }
  
  public function setStagePerformanceChangeInsights($stagePerformanceChangeInsights)
  {
    $this->stagePerformanceChangeInsights = $stagePerformanceChangeInsights;
  }
  
  public function getStagePerformanceChangeInsights()
  {
    return $this->stagePerformanceChangeInsights;
  }
  
  public function setStagePerformanceStandaloneInsights($stagePerformanceStandaloneInsights)
  {
    $this->stagePerformanceStandaloneInsights = $stagePerformanceStandaloneInsights;
  }
  
  public function getStagePerformanceStandaloneInsights()
  {
    return $this->stagePerformanceStandaloneInsights;
  }
}


class_alias(PerformanceInsights::class, 'Google_Service_Bigquery_PerformanceInsights');
