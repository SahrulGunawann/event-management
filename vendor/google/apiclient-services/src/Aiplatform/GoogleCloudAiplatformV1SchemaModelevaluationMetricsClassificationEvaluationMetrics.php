<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetrics';
  
  public $auPrc;
  
  public $auRoc;
  protected $confidenceMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetricsConfidenceMetrics::class;
  protected $confidenceMetricsDataType = 'array';
  protected $confusionMatrixType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  
  public $logLoss;

  
  public function setAuPrc($auPrc)
  {
    $this->auPrc = $auPrc;
  }
  
  public function getAuPrc()
  {
    return $this->auPrc;
  }
  
  public function setAuRoc($auRoc)
  {
    $this->auRoc = $auRoc;
  }
  
  public function getAuRoc()
  {
    return $this->auRoc;
  }
  
  public function setConfidenceMetrics($confidenceMetrics)
  {
    $this->confidenceMetrics = $confidenceMetrics;
  }
  
  public function getConfidenceMetrics()
  {
    return $this->confidenceMetrics;
  }
  
  public function setConfusionMatrix(GoogleCloudAiplatformV1SchemaModelevaluationMetricsConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setLogLoss($logLoss)
  {
    $this->logLoss = $logLoss;
  }
  
  public function getLogLoss()
  {
    return $this->logLoss;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsClassificationEvaluationMetrics');
