<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationResults extends \Google\Model
{
  
  public $evaluationSet;
  protected $summaryMetricsType = GoogleCloudAiplatformV1SummaryMetrics::class;
  protected $summaryMetricsDataType = '';

  
  public function setEvaluationSet($evaluationSet)
  {
    $this->evaluationSet = $evaluationSet;
  }
  
  public function getEvaluationSet()
  {
    return $this->evaluationSet;
  }
  
  public function setSummaryMetrics(GoogleCloudAiplatformV1SummaryMetrics $summaryMetrics)
  {
    $this->summaryMetrics = $summaryMetrics;
  }
  
  public function getSummaryMetrics()
  {
    return $this->summaryMetrics;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationResults::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationResults');
