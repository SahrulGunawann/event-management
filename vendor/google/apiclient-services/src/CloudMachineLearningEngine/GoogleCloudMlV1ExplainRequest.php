<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ExplainRequest extends \Google\Model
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


class_alias(GoogleCloudMlV1ExplainRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ExplainRequest');
