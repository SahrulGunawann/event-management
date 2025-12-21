<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ClientConnectionConfig extends \Google\Model
{
  
  public $inferenceTimeout;

  
  public function setInferenceTimeout($inferenceTimeout)
  {
    $this->inferenceTimeout = $inferenceTimeout;
  }
  
  public function getInferenceTimeout()
  {
    return $this->inferenceTimeout;
  }
}


class_alias(GoogleCloudAiplatformV1ClientConnectionConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ClientConnectionConfig');
