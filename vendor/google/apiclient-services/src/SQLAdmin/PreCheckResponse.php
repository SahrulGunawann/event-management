<?php


namespace Google\Service\SQLAdmin;

class PreCheckResponse extends \Google\Collection
{
  
  public const MESSAGE_TYPE_MESSAGE_TYPE_UNSPECIFIED = 'MESSAGE_TYPE_UNSPECIFIED';
  
  public const MESSAGE_TYPE_INFO = 'INFO';
  
  public const MESSAGE_TYPE_WARNING = 'WARNING';
  
  public const MESSAGE_TYPE_ERROR = 'ERROR';
  protected $collection_key = 'actionsRequired';
  
  public $actionsRequired;
  
  public $message;
  
  public $messageType;

  
  public function setActionsRequired($actionsRequired)
  {
    $this->actionsRequired = $actionsRequired;
  }
  
  public function getActionsRequired()
  {
    return $this->actionsRequired;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
}


class_alias(PreCheckResponse::class, 'Google_Service_SQLAdmin_PreCheckResponse');
