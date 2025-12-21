<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentRevisionHumanReview extends \Google\Model
{
  
  public $state;
  
  public $stateMessage;

  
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentRevisionHumanReview::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentRevisionHumanReview');
