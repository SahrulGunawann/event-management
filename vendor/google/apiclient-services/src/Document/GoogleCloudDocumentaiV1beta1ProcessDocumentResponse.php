<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1ProcessDocumentResponse extends \Google\Model
{
  protected $inputConfigType = GoogleCloudDocumentaiV1beta1InputConfig::class;
  protected $inputConfigDataType = '';
  protected $outputConfigType = GoogleCloudDocumentaiV1beta1OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setInputConfig(GoogleCloudDocumentaiV1beta1InputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setOutputConfig(GoogleCloudDocumentaiV1beta1OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1ProcessDocumentResponse::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1ProcessDocumentResponse');
