<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1EntityTypeMetadata extends \Google\Model
{
  protected $humanReviewLabelingMetadataType = GoogleCloudDocumentaiV1HumanReviewLabelingMetadata::class;
  protected $humanReviewLabelingMetadataDataType = '';
  protected $humanReviewMetadataType = GoogleCloudDocumentaiV1HumanReviewValidationMetadata::class;
  protected $humanReviewMetadataDataType = '';
  
  public $inactive;

  
  public function setHumanReviewLabelingMetadata(GoogleCloudDocumentaiV1HumanReviewLabelingMetadata $humanReviewLabelingMetadata)
  {
    $this->humanReviewLabelingMetadata = $humanReviewLabelingMetadata;
  }
  
  public function getHumanReviewLabelingMetadata()
  {
    return $this->humanReviewLabelingMetadata;
  }
  
  public function setHumanReviewMetadata(GoogleCloudDocumentaiV1HumanReviewValidationMetadata $humanReviewMetadata)
  {
    $this->humanReviewMetadata = $humanReviewMetadata;
  }
  
  public function getHumanReviewMetadata()
  {
    return $this->humanReviewMetadata;
  }
  
  public function setInactive($inactive)
  {
    $this->inactive = $inactive;
  }
  
  public function getInactive()
  {
    return $this->inactive;
  }
}


class_alias(GoogleCloudDocumentaiV1EntityTypeMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1EntityTypeMetadata');
