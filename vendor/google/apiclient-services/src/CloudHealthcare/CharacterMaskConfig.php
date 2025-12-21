<?php


namespace Google\Service\CloudHealthcare;

class CharacterMaskConfig extends \Google\Model
{
  
  public $maskingCharacter;

  
  public function setMaskingCharacter($maskingCharacter)
  {
    $this->maskingCharacter = $maskingCharacter;
  }
  
  public function getMaskingCharacter()
  {
    return $this->maskingCharacter;
  }
}


class_alias(CharacterMaskConfig::class, 'Google_Service_CloudHealthcare_CharacterMaskConfig');
