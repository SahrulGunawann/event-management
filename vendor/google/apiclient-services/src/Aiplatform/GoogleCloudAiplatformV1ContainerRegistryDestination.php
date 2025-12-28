<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ContainerRegistryDestination extends \Google\Model
{
  
  public $outputUri;

  
  public function setOutputUri($outputUri)
  {
    $this->outputUri = $outputUri;
  }
  
  public function getOutputUri()
  {
    return $this->outputUri;
  }
}


class_alias(GoogleCloudAiplatformV1ContainerRegistryDestination::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ContainerRegistryDestination');
