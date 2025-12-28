<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenieSource extends \Google\Model
{
  
  public $baseModelUri;

  
  public function setBaseModelUri($baseModelUri)
  {
    $this->baseModelUri = $baseModelUri;
  }
  
  public function getBaseModelUri()
  {
    return $this->baseModelUri;
  }
}


class_alias(GoogleCloudAiplatformV1GenieSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenieSource');
