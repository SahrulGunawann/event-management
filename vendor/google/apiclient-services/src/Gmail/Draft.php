<?php


namespace Google\Service\Gmail;

class Draft extends \Google\Model
{
  
  public $id;
  protected $messageType = Message::class;
  protected $messageDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(Draft::class, 'Google_Service_Gmail_Draft');
