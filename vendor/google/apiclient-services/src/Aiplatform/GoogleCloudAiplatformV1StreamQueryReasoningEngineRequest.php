<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StreamQueryReasoningEngineRequest extends \Google\Model
{
  
  public $classMethod;
  
  public $input;

  
  public function setClassMethod($classMethod)
  {
    $this->classMethod = $classMethod;
  }
  
  public function getClassMethod()
  {
    return $this->classMethod;
  }
  
  public function setInput($input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
}


class_alias(GoogleCloudAiplatformV1StreamQueryReasoningEngineRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StreamQueryReasoningEngineRequest');
