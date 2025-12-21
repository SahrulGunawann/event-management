<?php


namespace Google\Service\ToolResults;

class PerfMetricsSummary extends \Google\Collection
{
  protected $collection_key = 'perfMetrics';
  protected $appStartTimeType = AppStartTime::class;
  protected $appStartTimeDataType = '';
  
  public $executionId;
  protected $graphicsStatsType = GraphicsStats::class;
  protected $graphicsStatsDataType = '';
  
  public $historyId;
  protected $perfEnvironmentType = PerfEnvironment::class;
  protected $perfEnvironmentDataType = '';
  
  public $perfMetrics;
  
  public $projectId;
  
  public $stepId;

  
  public function setAppStartTime(AppStartTime $appStartTime)
  {
    $this->appStartTime = $appStartTime;
  }
  
  public function getAppStartTime()
  {
    return $this->appStartTime;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setGraphicsStats(GraphicsStats $graphicsStats)
  {
    $this->graphicsStats = $graphicsStats;
  }
  
  public function getGraphicsStats()
  {
    return $this->graphicsStats;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setPerfEnvironment(PerfEnvironment $perfEnvironment)
  {
    $this->perfEnvironment = $perfEnvironment;
  }
  
  public function getPerfEnvironment()
  {
    return $this->perfEnvironment;
  }
  
  public function setPerfMetrics($perfMetrics)
  {
    $this->perfMetrics = $perfMetrics;
  }
  
  public function getPerfMetrics()
  {
    return $this->perfMetrics;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setStepId($stepId)
  {
    $this->stepId = $stepId;
  }
  
  public function getStepId()
  {
    return $this->stepId;
  }
}


class_alias(PerfMetricsSummary::class, 'Google_Service_ToolResults_PerfMetricsSummary');
