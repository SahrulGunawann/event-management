<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DirectRawPredictRequest extends \Google\Model
{
  
  public $input;
  
  public $methodName;

  
  public function setInput($input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setMethodName($methodName)
  {
    $this->methodName = $methodName;
  }
  
  public function getMethodName()
  {
    return $this->methodName;
  }
}


class_alias(GoogleCloudAiplatformV1DirectRawPredictRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DirectRawPredictRequest');
