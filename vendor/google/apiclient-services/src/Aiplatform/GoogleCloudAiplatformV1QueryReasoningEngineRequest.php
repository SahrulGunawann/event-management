<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QueryReasoningEngineRequest extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1QueryReasoningEngineRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QueryReasoningEngineRequest');
