<?php


namespace Google\Service\Books;

class DictlayerdataDictWords extends \Google\Collection
{
  protected $collection_key = 'senses';
  protected $derivativesType = DictlayerdataDictWordsDerivatives::class;
  protected $derivativesDataType = 'array';
  protected $examplesType = DictlayerdataDictWordsExamples::class;
  protected $examplesDataType = 'array';
  protected $sensesType = DictlayerdataDictWordsSenses::class;
  protected $sensesDataType = 'array';
  protected $sourceType = DictlayerdataDictWordsSource::class;
  protected $sourceDataType = '';

  
  public function setDerivatives($derivatives)
  {
    $this->derivatives = $derivatives;
  }
  
  public function getDerivatives()
  {
    return $this->derivatives;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setSenses($senses)
  {
    $this->senses = $senses;
  }
  
  public function getSenses()
  {
    return $this->senses;
  }
  
  public function setSource(DictlayerdataDictWordsSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(DictlayerdataDictWords::class, 'Google_Service_Books_DictlayerdataDictWords');
