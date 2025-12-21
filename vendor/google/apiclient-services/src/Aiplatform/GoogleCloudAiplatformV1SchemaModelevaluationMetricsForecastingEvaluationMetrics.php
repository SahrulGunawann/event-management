<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'quantileMetrics';
  
  public $meanAbsoluteError;
  
  public $meanAbsolutePercentageError;
  protected $quantileMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetricsQuantileMetricsEntry::class;
  protected $quantileMetricsDataType = 'array';
  
  public $rSquared;
  
  public $rootMeanSquaredError;
  
  public $rootMeanSquaredLogError;
  
  public $rootMeanSquaredPercentageError;
  
  public $weightedAbsolutePercentageError;

  
  public function setMeanAbsoluteError($meanAbsoluteError)
  {
    $this->meanAbsoluteError = $meanAbsoluteError;
  }
  
  public function getMeanAbsoluteError()
  {
    return $this->meanAbsoluteError;
  }
  
  public function setMeanAbsolutePercentageError($meanAbsolutePercentageError)
  {
    $this->meanAbsolutePercentageError = $meanAbsolutePercentageError;
  }
  
  public function getMeanAbsolutePercentageError()
  {
    return $this->meanAbsolutePercentageError;
  }
  
  public function setQuantileMetrics($quantileMetrics)
  {
    $this->quantileMetrics = $quantileMetrics;
  }
  
  public function getQuantileMetrics()
  {
    return $this->quantileMetrics;
  }
  
  public function setRSquared($rSquared)
  {
    $this->rSquared = $rSquared;
  }
  
  public function getRSquared()
  {
    return $this->rSquared;
  }
  
  public function setRootMeanSquaredError($rootMeanSquaredError)
  {
    $this->rootMeanSquaredError = $rootMeanSquaredError;
  }
  
  public function getRootMeanSquaredError()
  {
    return $this->rootMeanSquaredError;
  }
  
  public function setRootMeanSquaredLogError($rootMeanSquaredLogError)
  {
    $this->rootMeanSquaredLogError = $rootMeanSquaredLogError;
  }
  
  public function getRootMeanSquaredLogError()
  {
    return $this->rootMeanSquaredLogError;
  }
  
  public function setRootMeanSquaredPercentageError($rootMeanSquaredPercentageError)
  {
    $this->rootMeanSquaredPercentageError = $rootMeanSquaredPercentageError;
  }
  
  public function getRootMeanSquaredPercentageError()
  {
    return $this->rootMeanSquaredPercentageError;
  }
  
  public function setWeightedAbsolutePercentageError($weightedAbsolutePercentageError)
  {
    $this->weightedAbsolutePercentageError = $weightedAbsolutePercentageError;
  }
  
  public function getWeightedAbsolutePercentageError()
  {
    return $this->weightedAbsolutePercentageError;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsForecastingEvaluationMetrics');
