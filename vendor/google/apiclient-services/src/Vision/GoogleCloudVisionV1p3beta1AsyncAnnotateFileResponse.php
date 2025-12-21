<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1AsyncAnnotateFileResponse extends \Google\Model
{
  protected $outputConfigType = GoogleCloudVisionV1p3beta1OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(GoogleCloudVisionV1p3beta1OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudVisionV1p3beta1AsyncAnnotateFileResponse::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1AsyncAnnotateFileResponse');
