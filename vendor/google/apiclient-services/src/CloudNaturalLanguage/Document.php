<?php


namespace Google\Service\CloudNaturalLanguage;

class Document extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PLAIN_TEXT = 'PLAIN_TEXT';
  
  public const TYPE_HTML = 'HTML';
  
  public $content;
  
  public $gcsContentUri;
  
  public $languageCode;
  
  public $type;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGcsContentUri($gcsContentUri)
  {
    $this->gcsContentUri = $gcsContentUri;
  }
  
  public function getGcsContentUri()
  {
    return $this->gcsContentUri;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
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


class_alias(Document::class, 'Google_Service_CloudNaturalLanguage_Document');
