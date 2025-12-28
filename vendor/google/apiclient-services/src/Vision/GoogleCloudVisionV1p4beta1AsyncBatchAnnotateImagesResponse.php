<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1AsyncBatchAnnotateImagesResponse extends \Google\Model
{
  protected $outputConfigType = GoogleCloudVisionV1p4beta1OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(GoogleCloudVisionV1p4beta1OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudVisionV1p4beta1AsyncBatchAnnotateImagesResponse::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1AsyncBatchAnnotateImagesResponse');
