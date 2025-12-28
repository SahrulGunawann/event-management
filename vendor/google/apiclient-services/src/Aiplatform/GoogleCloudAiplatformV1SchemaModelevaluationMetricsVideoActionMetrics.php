<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetrics';
  protected $confidenceMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionMetricsConfidenceMetrics::class;
  protected $confidenceMetricsDataType = 'array';
  
  public $meanAveragePrecision;
  
  public $precisionWindowLength;

  
  public function setConfidenceMetrics($confidenceMetrics)
  {
    $this->confidenceMetrics = $confidenceMetrics;
  }
  
  public function getConfidenceMetrics()
  {
    return $this->confidenceMetrics;
  }
  
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
  
  public function setPrecisionWindowLength($precisionWindowLength)
  {
    $this->precisionWindowLength = $precisionWindowLength;
  }
  
  public function getPrecisionWindowLength()
  {
    return $this->precisionWindowLength;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionMetrics');
