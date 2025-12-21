<?php


namespace Google\Service\CloudComposer;

class ConfigConflict extends \Google\Model
{
  
  public const TYPE_CONFLICT_TYPE_UNSPECIFIED = 'CONFLICT_TYPE_UNSPECIFIED';
  
  public const TYPE_BLOCKING = 'BLOCKING';
  
  public const TYPE_NON_BLOCKING = 'NON_BLOCKING';
  
  public $message;
  
  public $type;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ConfigConflict::class, 'Google_Service_CloudComposer_ConfigConflict');
