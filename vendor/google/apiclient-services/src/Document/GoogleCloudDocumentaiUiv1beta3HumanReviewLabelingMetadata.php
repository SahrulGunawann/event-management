<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3HumanReviewLabelingMetadata extends \Google\Model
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


class_alias(GoogleCloudDocumentaiUiv1beta3HumanReviewLabelingMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3HumanReviewLabelingMetadata');
