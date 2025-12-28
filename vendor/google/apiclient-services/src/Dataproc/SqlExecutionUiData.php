<?php


namespace Google\Service\Dataproc;

class SqlExecutionUiData extends \Google\Collection
{
  protected $collection_key = 'stages';
  
  public $completionTime;
  
  public $description;
  
  public $details;
  
  public $errorMessage;
  
  public $executionId;
  
  public $jobs;
  
  public $metricValues;
  
  public $metricValuesIsNull;
  protected $metricsType = SqlPlanMetric::class;
  protected $metricsDataType = 'array';
  
  public $modifiedConfigs;
  
  public $physicalPlanDescription;
  
  public $rootExecutionId;
  
  public $stages;
  
  public $submissionTime;

  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
  
  public function setMetricValues($metricValues)
  {
    $this->metricValues = $metricValues;
  }
  
  public function getMetricValues()
  {
    return $this->metricValues;
  }
  
  public function setMetricValuesIsNull($metricValuesIsNull)
  {
    $this->metricValuesIsNull = $metricValuesIsNull;
  }
  
  public function getMetricValuesIsNull()
  {
    return $this->metricValuesIsNull;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setModifiedConfigs($modifiedConfigs)
  {
    $this->modifiedConfigs = $modifiedConfigs;
  }
  
  public function getModifiedConfigs()
  {
    return $this->modifiedConfigs;
  }
  
  public function setPhysicalPlanDescription($physicalPlanDescription)
  {
    $this->physicalPlanDescription = $physicalPlanDescription;
  }
  
  public function getPhysicalPlanDescription()
  {
    return $this->physicalPlanDescription;
  }
  
  public function setRootExecutionId($rootExecutionId)
  {
    $this->rootExecutionId = $rootExecutionId;
  }
  
  public function getRootExecutionId()
  {
    return $this->rootExecutionId;
  }
  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
  }
  
  public function setSubmissionTime($submissionTime)
  {
    $this->submissionTime = $submissionTime;
  }
  
  public function getSubmissionTime()
  {
    return $this->submissionTime;
  }
}


class_alias(SqlExecutionUiData::class, 'Google_Service_Dataproc_SqlExecutionUiData');
