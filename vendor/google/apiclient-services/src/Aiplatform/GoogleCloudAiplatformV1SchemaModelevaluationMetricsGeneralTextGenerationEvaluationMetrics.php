<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaModelevaluationMetricsGeneralTextGenerationEvaluationMetrics extends \Google\Model
{
  
  public $bleu;
  
  public $rougeLSum;

  
  public function setBleu($bleu)
  {
    $this->bleu = $bleu;
  }
  
  public function getBleu()
  {
    return $this->bleu;
  }
  
  public function setRougeLSum($rougeLSum)
  {
    $this->rougeLSum = $rougeLSum;
  }
  
  public function getRougeLSum()
  {
    return $this->rougeLSum;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaModelevaluationMetricsGeneralTextGenerationEvaluationMetrics::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaModelevaluationMetricsGeneralTextGenerationEvaluationMetrics');
