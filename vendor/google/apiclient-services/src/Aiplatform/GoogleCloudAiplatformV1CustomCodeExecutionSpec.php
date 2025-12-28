<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CustomCodeExecutionSpec extends \Google\Model
{
  
  public $evaluationFunction;

  
  public function setEvaluationFunction($evaluationFunction)
  {
    $this->evaluationFunction = $evaluationFunction;
  }
  
  public function getEvaluationFunction()
  {
    return $this->evaluationFunction;
  }
}


class_alias(GoogleCloudAiplatformV1CustomCodeExecutionSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CustomCodeExecutionSpec');
