<?php


namespace Google\Service\Dataflow;

class StructuredMessage extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $messageKey;
  
  public $messageText;
  protected $parametersType = Parameter::class;
  protected $parametersDataType = 'array';

  
  public function setMessageKey($messageKey)
  {
    $this->messageKey = $messageKey;
  }
  
  public function getMessageKey()
  {
    return $this->messageKey;
  }
  
  public function setMessageText($messageText)
  {
    $this->messageText = $messageText;
  }
  
  public function getMessageText()
  {
    return $this->messageText;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(StructuredMessage::class, 'Google_Service_Dataflow_StructuredMessage');
