<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Validation extends \Google\Model
{
  
  public const INPUT_TYPE_INPUT_TYPE_UNSPECIFIED = 'INPUT_TYPE_UNSPECIFIED';
  
  public const INPUT_TYPE_TEXT = 'TEXT';
  
  public const INPUT_TYPE_INTEGER = 'INTEGER';
  
  public const INPUT_TYPE_FLOAT = 'FLOAT';
  
  public const INPUT_TYPE_EMAIL = 'EMAIL';
  
  public const INPUT_TYPE_EMOJI_PICKER = 'EMOJI_PICKER';
  
  public $characterLimit;
  
  public $inputType;

  
  public function setCharacterLimit($characterLimit)
  {
    $this->characterLimit = $characterLimit;
  }
  
  public function getCharacterLimit()
  {
    return $this->characterLimit;
  }
  
  public function setInputType($inputType)
  {
    $this->inputType = $inputType;
  }
  
  public function getInputType()
  {
    return $this->inputType;
  }
}


class_alias(GoogleAppsCardV1Validation::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Validation');
