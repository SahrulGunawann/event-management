<?php


namespace Google\Service\Books;

class DictlayerdataDict extends \Google\Collection
{
  protected $collection_key = 'words';
  protected $sourceType = DictlayerdataDictSource::class;
  protected $sourceDataType = '';
  protected $wordsType = DictlayerdataDictWords::class;
  protected $wordsDataType = 'array';

  
  public function setSource(DictlayerdataDictSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(DictlayerdataDict::class, 'Google_Service_Books_DictlayerdataDict');
