<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1UndeployProcessorVersionMetadata extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1UndeployProcessorVersionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1UndeployProcessorVersionMetadata');
