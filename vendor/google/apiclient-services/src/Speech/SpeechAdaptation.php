<?php


namespace Google\Service\Speech;

class SpeechAdaptation extends \Google\Collection
{
  protected $collection_key = 'phraseSets';
  protected $abnfGrammarType = ABNFGrammar::class;
  protected $abnfGrammarDataType = '';
  protected $customClassesType = CustomClass::class;
  protected $customClassesDataType = 'array';
  
  public $phraseSetReferences;
  protected $phraseSetsType = PhraseSet::class;
  protected $phraseSetsDataType = 'array';

  
  public function setAbnfGrammar(ABNFGrammar $abnfGrammar)
  {
    $this->abnfGrammar = $abnfGrammar;
  }
  
  public function getAbnfGrammar()
  {
    return $this->abnfGrammar;
  }
  
  public function setCustomClasses($customClasses)
  {
    $this->customClasses = $customClasses;
  }
  
  public function getCustomClasses()
  {
    return $this->customClasses;
  }
  
  public function setPhraseSetReferences($phraseSetReferences)
  {
    $this->phraseSetReferences = $phraseSetReferences;
  }
  
  public function getPhraseSetReferences()
  {
    return $this->phraseSetReferences;
  }
  
  public function setPhraseSets($phraseSets)
  {
    $this->phraseSets = $phraseSets;
  }
  
  public function getPhraseSets()
  {
    return $this->phraseSets;
  }
}


class_alias(SpeechAdaptation::class, 'Google_Service_Speech_SpeechAdaptation');
