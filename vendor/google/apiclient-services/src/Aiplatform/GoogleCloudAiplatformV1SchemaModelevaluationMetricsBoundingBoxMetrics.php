<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetrics';
  protected $confidenceMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetricsConfidenceMetrics::class;
  protected $confidenceMetricsDataType = 'array';
  
  public $iouThreshold;
  
  public $meanAveragePrecision;

  
  public function setConfidenceMetrics($confidenceMetrics)
  {
    $this->confidenceMetrics = $confidenceMetrics;
  }
  
  public function getConfidenceMetrics()
  {
    return $this->confidenceMetrics;
  }
  
  public function setIouThreshold($iouThreshold)
  {
    $this->iouThreshold = $iouThreshold;
  }
  
  public function getIouThreshold()
  {
    return $this->iouThreshold;
  }
  
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetrics');
