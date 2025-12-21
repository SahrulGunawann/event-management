<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsExamples extends \Google\Model
{
  protected $sourceType = DictlayerdataDictWordsExamplesSource::class;
  protected $sourceDataType = '';
  
  public $text;

  
  public function setSource(DictlayerdataDictWordsExamplesSource $source)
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


class_alias(DictlayerdataDictWordsExamples::class, 'Google_Service_Books_DictlayerdataDictWordsExamples');
