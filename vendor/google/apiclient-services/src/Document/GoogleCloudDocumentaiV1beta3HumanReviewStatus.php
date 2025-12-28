<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3HumanReviewStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SKIPPED = 'SKIPPED';
  
  public const STATE_VALIDATION_PASSED = 'VALIDATION_PASSED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_ERROR = 'ERROR';
  
  public $humanReviewOperation;
  
  public $state;
  
  public $stateMessage;

  
  public function setHumanReviewOperation($humanReviewOperation)
  {
    $this->humanReviewOperation = $humanReviewOperation;
  }
  
  public function getHumanReviewOperation()
  {
    return $this->humanReviewOperation;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3HumanReviewStatus::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3HumanReviewStatus');
