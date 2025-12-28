<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ResourceRuntime extends \Google\Model
{
  
  public $accessUris;

  
  public function setAccessUris($accessUris)
  {
    $this->accessUris = $accessUris;
  }
  
  public function getAccessUris()
  {
    return $this->accessUris;
  }
}


class_alias(GoogleCloudAiplatformV1ResourceRuntime::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ResourceRuntime');
