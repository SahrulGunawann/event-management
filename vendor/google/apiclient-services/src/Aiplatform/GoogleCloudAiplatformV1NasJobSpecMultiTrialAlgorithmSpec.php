<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpec extends \Google\Model
{
  
  public const MULTI_TRIAL_ALGORITHM_MULTI_TRIAL_ALGORITHM_UNSPECIFIED = 'MULTI_TRIAL_ALGORITHM_UNSPECIFIED';
  
  public const MULTI_TRIAL_ALGORITHM_REINFORCEMENT_LEARNING = 'REINFORCEMENT_LEARNING';
  
  public const MULTI_TRIAL_ALGORITHM_GRID_SEARCH = 'GRID_SEARCH';
  protected $metricType = GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecMetricSpec::class;
  protected $metricDataType = '';
  
  public $multiTrialAlgorithm;
  protected $searchTrialSpecType = GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecSearchTrialSpec::class;
  protected $searchTrialSpecDataType = '';
  protected $trainTrialSpecType = GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecTrainTrialSpec::class;
  protected $trainTrialSpecDataType = '';

  
  public function setMetric(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecMetricSpec $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMultiTrialAlgorithm($multiTrialAlgorithm)
  {
    $this->multiTrialAlgorithm = $multiTrialAlgorithm;
  }
  
  public function getMultiTrialAlgorithm()
  {
    return $this->multiTrialAlgorithm;
  }
  
  public function setSearchTrialSpec(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecSearchTrialSpec $searchTrialSpec)
  {
    $this->searchTrialSpec = $searchTrialSpec;
  }
  
  public function getSearchTrialSpec()
  {
    return $this->searchTrialSpec;
  }
  
  public function setTrainTrialSpec(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecTrainTrialSpec $trainTrialSpec)
  {
    $this->trainTrialSpec = $trainTrialSpec;
  }
  
  public function getTrainTrialSpec()
  {
    return $this->trainTrialSpec;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpec');
