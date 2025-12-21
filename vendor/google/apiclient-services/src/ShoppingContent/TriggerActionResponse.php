<?php


namespace Google\Service\ShoppingContent;

class TriggerActionResponse extends \Google\Model
{
  
  public $message;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(TriggerActionResponse::class, 'Google_Service_ShoppingContent_TriggerActionResponse');
