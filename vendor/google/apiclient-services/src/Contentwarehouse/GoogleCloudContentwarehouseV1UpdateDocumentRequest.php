<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UpdateDocumentRequest extends \Google\Model
{
  protected $cloudAiDocumentOptionType = GoogleCloudContentwarehouseV1CloudAIDocumentOption::class;
  protected $cloudAiDocumentOptionDataType = '';
  protected $documentType = GoogleCloudContentwarehouseV1Document::class;
  protected $documentDataType = '';
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';
  protected $updateOptionsType = GoogleCloudContentwarehouseV1UpdateOptions::class;
  protected $updateOptionsDataType = '';

  
  public function setCloudAiDocumentOption(GoogleCloudContentwarehouseV1CloudAIDocumentOption $cloudAiDocumentOption)
  {
    $this->cloudAiDocumentOption = $cloudAiDocumentOption;
  }
  
  public function getCloudAiDocumentOption()
  {
    return $this->cloudAiDocumentOption;
  }
  
  public function setDocument(GoogleCloudContentwarehouseV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setRequestMetadata(GoogleCloudContentwarehouseV1RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
  
  public function setUpdateOptions(GoogleCloudContentwarehouseV1UpdateOptions $updateOptions)
  {
    $this->updateOptions = $updateOptions;
  }
  
  public function getUpdateOptions()
  {
    return $this->updateOptions;
  }
}


class_alias(GoogleCloudContentwarehouseV1UpdateDocumentRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UpdateDocumentRequest');
