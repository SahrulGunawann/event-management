<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageObjectDetectionEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'boundingBoxMetrics';
  
  public $boundingBoxMeanAveragePrecision;
  protected $boundingBoxMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsBoundingBoxMetrics::class;
  protected $boundingBoxMetricsDataType = 'array';
  
  public $evaluatedBoundingBoxCount;

  
  public function setBoundingBoxMeanAveragePrecision($boundingBoxMeanAveragePrecision)
  {
    $this->boundingBoxMeanAveragePrecision = $boundingBoxMeanAveragePrecision;
  }
  
  public function getBoundingBoxMeanAveragePrecision()
  {
    return $this->boundingBoxMeanAveragePrecision;
  }
  
  public function setBoundingBoxMetrics($boundingBoxMetrics)
  {
    $this->boundingBoxMetrics = $boundingBoxMetrics;
  }
  
  public function getBoundingBoxMetrics()
  {
    return $this->boundingBoxMetrics;
  }
  
  public function setEvaluatedBoundingBoxCount($evaluatedBoundingBoxCount)
  {
    $this->evaluatedBoundingBoxCount = $evaluatedBoundingBoxCount;
  }
  
  public function getEvaluatedBoundingBoxCount()
  {
    return $this->evaluatedBoundingBoxCount;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageObjectDetectionEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsImageObjectDetectionEvaluationMetrics');
