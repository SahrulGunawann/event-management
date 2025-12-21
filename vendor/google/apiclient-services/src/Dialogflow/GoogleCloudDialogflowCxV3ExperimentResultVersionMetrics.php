<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExperimentResultVersionMetrics extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $metricsType = GoogleCloudDialogflowCxV3ExperimentResultMetric::class;
  protected $metricsDataType = 'array';
  
  public $sessionCount;
  
  public $version;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setSessionCount($sessionCount)
  {
    $this->sessionCount = $sessionCount;
  }
  
  public function getSessionCount()
  {
    return $this->sessionCount;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExperimentResultVersionMetrics::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExperimentResultVersionMetrics');
