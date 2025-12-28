<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BigQueryDestination extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1BigQueryDestination::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BigQueryDestination');
