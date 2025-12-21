<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsTextExtractionEvaluationMetricsConfidenceMetrics extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $f1Score;
  
  public $precision;
  
  public $recall;

  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setF1Score($f1Score)
  {
    $this->f1Score = $f1Score;
  }
  
  public function getF1Score()
  {
    return $this->f1Score;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setRecall($recall)
  {
    $this->recall = $recall;
  }
  
  public function getRecall()
  {
    return $this->recall;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsTextExtractionEvaluationMetricsConfidenceMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsTextExtractionEvaluationMetricsConfidenceMetrics');
