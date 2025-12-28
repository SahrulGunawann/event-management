<?php


namespace Google\Service\MigrationCenterAPI;

class GenericInsight extends \Google\Collection
{
  protected $collection_key = 'additionalInformation';
  
  public $additionalInformation;
  
  public $defaultMessage;
  
  public $messageId;

  
  public function setAdditionalInformation($additionalInformation)
  {
    $this->additionalInformation = $additionalInformation;
  }
  
  public function getAdditionalInformation()
  {
    return $this->additionalInformation;
  }
  
  public function setDefaultMessage($defaultMessage)
  {
    $this->defaultMessage = $defaultMessage;
  }
  
  public function getDefaultMessage()
  {
    return $this->defaultMessage;
  }
  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
}


class_alias(GenericInsight::class, 'Google_Service_MigrationCenterAPI_GenericInsight');
