<?php


namespace Google\Service\FirebaseCloudMessaging;

class SendMessageRequest extends \Google\Model
{
  protected $messageType = Message::class;
  protected $messageDataType = '';
  
  public $validateOnly;

  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(SendMessageRequest::class, 'Google_Service_FirebaseCloudMessaging_SendMessageRequest');
