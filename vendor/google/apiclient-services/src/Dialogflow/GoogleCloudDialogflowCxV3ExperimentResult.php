<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExperimentResult extends \Google\Collection
{
  protected $collection_key = 'versionMetrics';
  
  public $lastUpdateTime;
  protected $versionMetricsType = GoogleCloudDialogflowCxV3ExperimentResultVersionMetrics::class;
  protected $versionMetricsDataType = 'array';

  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setVersionMetrics($versionMetrics)
  {
    $this->versionMetrics = $versionMetrics;
  }
  
  public function getVersionMetrics()
  {
    return $this->versionMetrics;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExperimentResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExperimentResult');
