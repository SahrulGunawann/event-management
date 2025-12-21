<?php


namespace Google\Service\Translate;

class DocumentTranslation extends \Google\Collection
{
  protected $collection_key = 'byteStreamOutputs';
  
  public $byteStreamOutputs;
  
  public $detectedLanguageCode;
  
  public $mimeType;

  
  public function setByteStreamOutputs($byteStreamOutputs)
  {
    $this->byteStreamOutputs = $byteStreamOutputs;
  }
  
  public function getByteStreamOutputs()
  {
    return $this->byteStreamOutputs;
  }
  
  public function setDetectedLanguageCode($detectedLanguageCode)
  {
    $this->detectedLanguageCode = $detectedLanguageCode;
  }
  
  public function getDetectedLanguageCode()
  {
    return $this->detectedLanguageCode;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(DocumentTranslation::class, 'Google_Service_Translate_DocumentTranslation');
