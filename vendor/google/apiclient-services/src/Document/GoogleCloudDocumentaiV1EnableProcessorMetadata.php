<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EnableProcessorMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiV1CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
}


class_alias(GoogleCloudDocumentaiV1EnableProcessorMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EnableProcessorMetadata');
