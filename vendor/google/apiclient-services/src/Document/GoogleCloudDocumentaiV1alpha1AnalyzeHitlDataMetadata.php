<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1alpha1AnalyzeHitlDataMetadata extends \Google\Model
{
  protected $commonMetadataType = GoogleCloudDocumentaiV1alpha1CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  public $commonMetadata;

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1alpha1CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
}


class_alias(GoogleCloudDocumentaiV1alpha1AnalyzeHitlDataMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1alpha1AnalyzeHitlDataMetadata');
