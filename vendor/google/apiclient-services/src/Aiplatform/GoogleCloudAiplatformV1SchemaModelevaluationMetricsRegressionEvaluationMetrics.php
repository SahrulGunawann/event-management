<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsRegressionEvaluationMetrics extends \Google\Model
{
  
  public $meanAbsoluteError;
  
  public $meanAbsolutePercentageError;
  
  public $rSquared;
  
  public $rootMeanSquaredError;
  
  public $rootMeanSquaredLogError;

  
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
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsRegressionEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsRegressionEvaluationMetrics');
