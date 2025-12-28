<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BigQuerySource extends \Google\Model
{
  
  public $inputUri;

  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
}


class_alias(GoogleCloudAiplatformV1BigQuerySource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BigQuerySource');
