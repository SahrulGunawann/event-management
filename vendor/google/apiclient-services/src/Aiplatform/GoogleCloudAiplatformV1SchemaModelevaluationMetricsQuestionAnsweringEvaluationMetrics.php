<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsQuestionAnsweringEvaluationMetrics extends \Google\Model
{
  
  public $exactMatch;

  
  public function setExactMatch($exactMatch)
  {
    $this->exactMatch = $exactMatch;
  }
  
  public function getExactMatch()
  {
    return $this->exactMatch;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsQuestionAnsweringEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsQuestionAnsweringEvaluationMetrics');
