<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionRecognitionMetrics extends \Google\Collection
{
  protected $collection_key = 'videoActionMetrics';
  
  public $evaluatedActionCount;
  protected $videoActionMetricsType = GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionMetrics::class;
  protected $videoActionMetricsDataType = 'array';

  
  public function setEvaluatedActionCount($evaluatedActionCount)
  {
    $this->evaluatedActionCount = $evaluatedActionCount;
  }
  
  public function getEvaluatedActionCount()
  {
    return $this->evaluatedActionCount;
  }
  
  public function setVideoActionMetrics($videoActionMetrics)
  {
    $this->videoActionMetrics = $videoActionMetrics;
  }
  
  public function getVideoActionMetrics()
  {
    return $this->videoActionMetrics;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionRecognitionMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsVideoActionRecognitionMetrics');
