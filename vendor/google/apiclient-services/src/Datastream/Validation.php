<?php


namespace Google\Service\Datastream;

class Validation extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_EXECUTED = 'NOT_EXECUTED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_PASSED = 'PASSED';
  
  public const STATE_WARNING = 'WARNING';
  protected $collection_key = 'message';
  
  public $code;
  
  public $description;
  protected $messageType = ValidationMessage::class;
  protected $messageDataType = 'array';
  
  public $state;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Validation::class, 'Google_Service_Datastream_Validation');
