<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3SetDefaultProcessorVersionMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiV1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3SetDefaultProcessorVersionMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3SetDefaultProcessorVersionMetadata');
