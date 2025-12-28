<?php


namespace Google\Service\Vision;

class TextProperty extends \Google\Collection
{
  protected $collection_key = 'detectedLanguages';
  protected $detectedBreakType = DetectedBreak::class;
  protected $detectedBreakDataType = '';
  protected $detectedLanguagesType = DetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';

  
  public function setDetectedBreak(DetectedBreak $detectedBreak)
  {
    $this->detectedBreak = $detectedBreak;
  }
  
  public function getDetectedBreak()
  {
    return $this->detectedBreak;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
}


class_alias(TextProperty::class, 'Google_Service_Vision_TextProperty');
