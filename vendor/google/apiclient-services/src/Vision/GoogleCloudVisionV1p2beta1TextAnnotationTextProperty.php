<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1TextAnnotationTextProperty extends \Google\Collection
{
  protected $collection_key = 'detectedLanguages';
  protected $detectedBreakType = GoogleCloudVisionV1p2beta1TextAnnotationDetectedBreak::class;
  protected $detectedBreakDataType = '';
  protected $detectedLanguagesType = GoogleCloudVisionV1p2beta1TextAnnotationDetectedLanguage::class;
  protected $detectedLanguagesDataType = 'array';

  
  public function setDetectedBreak(GoogleCloudVisionV1p2beta1TextAnnotationDetectedBreak $detectedBreak)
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


class_alias(GoogleCloudVisionV1p2beta1TextAnnotationTextProperty::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1TextAnnotationTextProperty');
