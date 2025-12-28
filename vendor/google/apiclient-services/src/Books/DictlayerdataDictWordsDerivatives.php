<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsDerivatives extends \Google\Model
{
  protected $sourceType = DictlayerdataDictWordsDerivativesSource::class;
  protected $sourceDataType = '';
  
  public $text;

  
  public function setSource(DictlayerdataDictWordsDerivativesSource $source)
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


class_alias(DictlayerdataDictWordsDerivatives::class, 'Google_Service_Books_DictlayerdataDictWordsDerivatives');
