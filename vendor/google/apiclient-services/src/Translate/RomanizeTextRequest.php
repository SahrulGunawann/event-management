<?php


namespace Google\Service\Translate;

class RomanizeTextRequest extends \Google\Collection
{
  protected $collection_key = 'contents';
  
  public $contents;
  
  public $sourceLanguageCode;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
}


class_alias(RomanizeTextRequest::class, 'Google_Service_Translate_RomanizeTextRequest');
