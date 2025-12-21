<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3HumanReviewValidationMetadata extends \Google\Model
{
  
  public $confidenceThreshold;
  
  public $enableValidation;

  
  public function setConfidenceThreshold($confidenceThreshold)
  {
    $this->confidenceThreshold = $confidenceThreshold;
  }
  
  public function getConfidenceThreshold()
  {
    return $this->confidenceThreshold;
  }
  
  public function setEnableValidation($enableValidation)
  {
    $this->enableValidation = $enableValidation;
  }
  
  public function getEnableValidation()
  {
    return $this->enableValidation;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3HumanReviewValidationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3HumanReviewValidationMetadata');
