<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GcsDestination extends \Google\Model
{
  
  public $outputUriPrefix;

  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
  }
}


class_alias(GoogleCloudAiplatformV1GcsDestination::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GcsDestination');
