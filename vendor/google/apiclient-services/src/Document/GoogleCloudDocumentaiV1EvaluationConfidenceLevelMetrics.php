<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EvaluationConfidenceLevelMetrics extends \Google\Model
{
  
  public $confidenceLevel;
  protected $metricsType = GoogleCloudDocumentaiV1EvaluationMetrics::class;
  protected $metricsDataType = '';

  
  public function setConfidenceLevel($confidenceLevel)
  {
    $this->confidenceLevel = $confidenceLevel;
  }
  
  public function getConfidenceLevel()
  {
    return $this->confidenceLevel;
  }
  
  public function setMetrics(GoogleCloudDocumentaiV1EvaluationMetrics $metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
}


class_alias(GoogleCloudDocumentaiV1EvaluationConfidenceLevelMetrics::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EvaluationConfidenceLevelMetrics');
