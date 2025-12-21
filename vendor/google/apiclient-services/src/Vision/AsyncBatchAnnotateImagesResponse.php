<?php


namespace Google\Service\Vision;

class AsyncBatchAnnotateImagesResponse extends \Google\Model
{
  protected $outputConfigType = OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(AsyncBatchAnnotateImagesResponse::class, 'Google_Service_Vision_AsyncBatchAnnotateImagesResponse');
