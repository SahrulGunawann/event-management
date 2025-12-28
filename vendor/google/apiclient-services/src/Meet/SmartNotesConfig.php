<?php


namespace Google\Service\Meet;

class SmartNotesConfig extends \Google\Model
{
  
  public const AUTO_SMART_NOTES_GENERATION_AUTO_GENERATION_TYPE_UNSPECIFIED = 'AUTO_GENERATION_TYPE_UNSPECIFIED';
  
  public const AUTO_SMART_NOTES_GENERATION_ON = 'ON';
  
  public const AUTO_SMART_NOTES_GENERATION_OFF = 'OFF';
  
  public $autoSmartNotesGeneration;

  
  public function setAutoSmartNotesGeneration($autoSmartNotesGeneration)
  {
    $this->autoSmartNotesGeneration = $autoSmartNotesGeneration;
  }
  
  public function getAutoSmartNotesGeneration()
  {
    return $this->autoSmartNotesGeneration;
  }
}


class_alias(SmartNotesConfig::class, 'Google_Service_Meet_SmartNotesConfig');
