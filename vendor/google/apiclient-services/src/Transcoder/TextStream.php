<?php


namespace Google\Service\Transcoder;

class TextStream extends \Google\Collection
{
  protected $collection_key = 'mapping';
  
  public $codec;
  
  public $displayName;
  
  public $languageCode;
  protected $mappingType = TextMapping::class;
  protected $mappingDataType = 'array';

  
  public function setCodec($codec)
  {
    $this->codec = $codec;
  }
  
  public function getCodec()
  {
    return $this->codec;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMapping($mapping)
  {
    $this->mapping = $mapping;
  }
  
  public function getMapping()
  {
    return $this->mapping;
  }
}


class_alias(TextStream::class, 'Google_Service_Transcoder_TextStream');
