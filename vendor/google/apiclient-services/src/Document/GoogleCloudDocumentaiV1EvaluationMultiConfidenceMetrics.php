<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EvaluationMultiConfidenceMetrics extends \Google\Collection
{
  
  public const METRICS_TYPE_METRICS_TYPE_UNSPECIFIED = 'METRICS_TYPE_UNSPECIFIED';
  
  public const METRICS_TYPE_AGGREGATE = 'AGGREGATE';
  protected $collection_key = 'confidenceLevelMetricsExact';
  
  public $auprc;
  
  public $auprcExact;
  protected $confidenceLevelMetricsType = GoogleCloudDocumentaiV1EvaluationConfidenceLevelMetrics::class;
  protected $confidenceLevelMetricsDataType = 'array';
  protected $confidenceLevelMetricsExactType = GoogleCloudDocumentaiV1EvaluationConfidenceLevelMetrics::class;
  protected $confidenceLevelMetricsExactDataType = 'array';
  
  public $estimatedCalibrationError;
  
  public $estimatedCalibrationErrorExact;
  
  public $metricsType;

  
  public function setAuprc($auprc)
  {
    $this->auprc = $auprc;
  }
  
  public function getAuprc()
  {
    return $this->auprc;
  }
  
  public function setAuprcExact($auprcExact)
  {
    $this->auprcExact = $auprcExact;
  }
  
  public function getAuprcExact()
  {
    return $this->auprcExact;
  }
  
  public function setConfidenceLevelMetrics($confidenceLevelMetrics)
  {
    $this->confidenceLevelMetrics = $confidenceLevelMetrics;
  }
  
  public function getConfidenceLevelMetrics()
  {
    return $this->confidenceLevelMetrics;
  }
  
  public function setConfidenceLevelMetricsExact($confidenceLevelMetricsExact)
  {
    $this->confidenceLevelMetricsExact = $confidenceLevelMetricsExact;
  }
  
  public function getConfidenceLevelMetricsExact()
  {
    return $this->confidenceLevelMetricsExact;
  }
  
  public function setEstimatedCalibrationError($estimatedCalibrationError)
  {
    $this->estimatedCalibrationError = $estimatedCalibrationError;
  }
  
  public function getEstimatedCalibrationError()
  {
    return $this->estimatedCalibrationError;
  }
  
  public function setEstimatedCalibrationErrorExact($estimatedCalibrationErrorExact)
  {
    $this->estimatedCalibrationErrorExact = $estimatedCalibrationErrorExact;
  }
  
  public function getEstimatedCalibrationErrorExact()
  {
    return $this->estimatedCalibrationErrorExact;
  }
  
  public function setMetricsType($metricsType)
  {
    $this->metricsType = $metricsType;
  }
  
  public function getMetricsType()
  {
    return $this->metricsType;
  }
}


class_alias(GoogleCloudDocumentaiV1EvaluationMultiConfidenceMetrics::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EvaluationMultiConfidenceMetrics');
