<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1EvaluationMetrics extends \Google\Model
{
  protected $classificationMetricsType = GoogleCloudDatalabelingV1beta1ClassificationMetrics::class;
  protected $classificationMetricsDataType = '';
  protected $objectDetectionMetricsType = GoogleCloudDatalabelingV1beta1ObjectDetectionMetrics::class;
  protected $objectDetectionMetricsDataType = '';

  
  public function setClassificationMetrics(GoogleCloudDatalabelingV1beta1ClassificationMetrics $classificationMetrics)
  {
    $this->classificationMetrics = $classificationMetrics;
  }
  
  public function getClassificationMetrics()
  {
    return $this->classificationMetrics;
  }
  
  public function setObjectDetectionMetrics(GoogleCloudDatalabelingV1beta1ObjectDetectionMetrics $objectDetectionMetrics)
  {
    $this->objectDetectionMetrics = $objectDetectionMetrics;
  }
  
  public function getObjectDetectionMetrics()
  {
    return $this->objectDetectionMetrics;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1EvaluationMetrics::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1EvaluationMetrics');
