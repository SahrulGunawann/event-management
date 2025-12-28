<?php


namespace Google\Service\CloudSearch;

class ErrorInfo extends \Google\Collection
{
  protected $collection_key = 'errorMessages';
  protected $errorMessagesType = ErrorMessage::class;
  protected $errorMessagesDataType = 'array';

  
  public function setErrorMessages($errorMessages)
  {
    $this->errorMessages = $errorMessages;
  }
  
  public function getErrorMessages()
  {
    return $this->errorMessages;
  }
}


class_alias(ErrorInfo::class, 'Google_Service_CloudSearch_ErrorInfo');
