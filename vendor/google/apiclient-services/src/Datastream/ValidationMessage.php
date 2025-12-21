<?php


namespace Google\Service\Datastream;

class ValidationMessage extends \Google\Model
{
  
  public const LEVEL_LEVEL_UNSPECIFIED = 'LEVEL_UNSPECIFIED';
  
  public const LEVEL_WARNING = 'WARNING';
  
  public const LEVEL_ERROR = 'ERROR';
  
  public $code;
  
  public $level;
  
  public $message;
  
  public $metadata;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(ValidationMessage::class, 'Google_Service_Datastream_ValidationMessage');
