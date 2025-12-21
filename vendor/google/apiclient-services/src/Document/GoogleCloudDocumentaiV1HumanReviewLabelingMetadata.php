<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1HumanReviewLabelingMetadata extends \Google\Model
{
  
  public $enableNormalizationEditing;

  
  public function setEnableNormalizationEditing($enableNormalizationEditing)
  {
    $this->enableNormalizationEditing = $enableNormalizationEditing;
  }
  
  public function getEnableNormalizationEditing()
  {
    return $this->enableNormalizationEditing;
  }
}


class_alias(GoogleCloudDocumentaiV1HumanReviewLabelingMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1HumanReviewLabelingMetadata');
