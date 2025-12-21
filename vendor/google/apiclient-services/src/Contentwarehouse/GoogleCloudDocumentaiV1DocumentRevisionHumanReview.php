<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentRevisionHumanReview extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentRevisionHumanReview::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentRevisionHumanReview');
