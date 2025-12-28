<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1PredictRequest extends \Google\Model
{
  protected $httpBodyType = GoogleApiHttpBody::class;
  protected $httpBodyDataType = '';

  
  public function setHttpBody(GoogleApiHttpBody $httpBody)
  {
    $this->httpBody = $httpBody;
  }
  
  public function getHttpBody()
  {
    return $this->httpBody;
  }
}


class_alias(GoogleCloudMlV1PredictRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1PredictRequest');
