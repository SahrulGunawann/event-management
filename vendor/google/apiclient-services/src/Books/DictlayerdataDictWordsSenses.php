<?php


namespace Google\Service\Books;

class DictlayerdataDictWordsSenses extends \Google\Collection
{
  protected $collection_key = 'synonyms';
  protected $conjugationsType = DictlayerdataDictWordsSensesConjugations::class;
  protected $conjugationsDataType = 'array';
  protected $definitionsType = DictlayerdataDictWordsSensesDefinitions::class;
  protected $definitionsDataType = 'array';
  
  public $partOfSpeech;
  
  public $pronunciation;
  
  public $pronunciationUrl;
  protected $sourceType = DictlayerdataDictWordsSensesSource::class;
  protected $sourceDataType = '';
  
  public $syllabification;
  protected $synonymsType = DictlayerdataDictWordsSensesSynonyms::class;
  protected $synonymsDataType = 'array';

  
  public function setConjugations($conjugations)
  {
    $this->conjugations = $conjugations;
  }
  
  public function getConjugations()
  {
    return $this->conjugations;
  }
  
  public function setDefinitions($definitions)
  {
    $this->definitions = $definitions;
  }
  
  public function getDefinitions()
  {
    return $this->definitions;
  }
  
  public function setPartOfSpeech($partOfSpeech)
  {
    $this->partOfSpeech = $partOfSpeech;
  }
  
  public function getPartOfSpeech()
  {
    return $this->partOfSpeech;
  }
  
  public function setPronunciation($pronunciation)
  {
    $this->pronunciation = $pronunciation;
  }
  
  public function getPronunciation()
  {
    return $this->pronunciation;
  }
  
  public function setPronunciationUrl($pronunciationUrl)
  {
    $this->pronunciationUrl = $pronunciationUrl;
  }
  
  public function getPronunciationUrl()
  {
    return $this->pronunciationUrl;
  }
  
  public function setSource(DictlayerdataDictWordsSensesSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSyllabification($syllabification)
  {
    $this->syllabification = $syllabification;
  }
  
  public function getSyllabification()
  {
    return $this->syllabification;
  }
  
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  
  public function getSynonyms()
  {
    return $this->synonyms;
  }
}


class_alias(DictlayerdataDictWordsSenses::class, 'Google_Service_Books_DictlayerdataDictWordsSenses');
