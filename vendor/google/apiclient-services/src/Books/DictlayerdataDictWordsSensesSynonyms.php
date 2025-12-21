<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsSensesSynonyms extends \Google\Model
{
  protected $sourceType = DictlayerdataDictWordsSensesSynonymsSource::class;
  protected $sourceDataType = '';
  
  public $text;

  
  public function setSource(DictlayerdataDictWordsSensesSynonymsSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(DictlayerdataDictWordsSensesSynonyms::class, 'Google_Service_Books_DictlayerdataDictWordsSensesSynonyms');
