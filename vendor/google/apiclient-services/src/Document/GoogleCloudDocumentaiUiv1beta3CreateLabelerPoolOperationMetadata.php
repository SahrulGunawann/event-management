<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3CreateLabelerPoolOperationMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';

  
  public function setCommonMetadata(GoogleCloudDocumentaiUiv1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3CreateLabelerPoolOperationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3CreateLabelerPoolOperationMetadata');
