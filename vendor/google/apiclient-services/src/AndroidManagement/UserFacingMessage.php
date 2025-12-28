<?php


namespace Google\Service\AndroidManagement;

class UserFacingMessage extends \Google\Model
{
  
  public $defaultMessage;
  
  public $localizedMessages;

  
  public function setDefaultMessage($defaultMessage)
  {
    $this->defaultMessage = $defaultMessage;
  }
  
  public function getDefaultMessage()
  {
    return $this->defaultMessage;
  }
  
  public function setLocalizedMessages($localizedMessages)
  {
    $this->localizedMessages = $localizedMessages;
  }
  
  public function getLocalizedMessages()
  {
    return $this->localizedMessages;
  }
}


class_alias(UserFacingMessage::class, 'Google_Service_AndroidManagement_UserFacingMessage');
