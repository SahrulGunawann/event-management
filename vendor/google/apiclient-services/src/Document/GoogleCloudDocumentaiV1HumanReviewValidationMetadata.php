<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1HumanReviewValidationMetadata extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1HumanReviewValidationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1HumanReviewValidationMetadata');
