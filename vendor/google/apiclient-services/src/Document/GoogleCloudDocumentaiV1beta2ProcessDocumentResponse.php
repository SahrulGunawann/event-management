<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2ProcessDocumentResponse extends \Google\Model
{
  protected $inputConfigType = GoogleCloudDocumentaiV1beta2InputConfig::class;
  protected $inputConfigDataType = '';
  protected $outputConfigType = GoogleCloudDocumentaiV1beta2OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setInputConfig(GoogleCloudDocumentaiV1beta2InputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setOutputConfig(GoogleCloudDocumentaiV1beta2OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2ProcessDocumentResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2ProcessDocumentResponse');
