<?php


namespace Google\Service\ManagedKafka;

class CheckCompatibilityResponse extends \Google\Collection
{
  protected $collection_key = 'messages';
  protected $internal_gapi_mappings = [
        "isCompatible" => "is_compatible",
  ];
  
  public $isCompatible;
  
  public $messages;

  
  public function setIsCompatible($isCompatible)
  {
    $this->isCompatible = $isCompatible;
  }
  
  public function getIsCompatible()
  {
    return $this->isCompatible;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
}


class_alias(CheckCompatibilityResponse::class, 'Google_Service_ManagedKafka_CheckCompatibilityResponse');
