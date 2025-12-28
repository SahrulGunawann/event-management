<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RawPredictRequest extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1RawPredictRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RawPredictRequest');
