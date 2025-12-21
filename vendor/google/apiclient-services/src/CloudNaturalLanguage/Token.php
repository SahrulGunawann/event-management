<?php


namespace Google\Service\CloudNaturalLanguage;

class Token extends \Google\Model
{
  protected $dependencyEdgeType = DependencyEdge::class;
  protected $dependencyEdgeDataType = '';
  
  public $lemma;
  protected $partOfSpeechType = PartOfSpeech::class;
  protected $partOfSpeechDataType = '';
  protected $textType = TextSpan::class;
  protected $textDataType = '';

  
  public function setDependencyEdge(DependencyEdge $dependencyEdge)
  {
    $this->dependencyEdge = $dependencyEdge;
  }
  
  public function getDependencyEdge()
  {
    return $this->dependencyEdge;
  }
  
  public function setLemma($lemma)
  {
    $this->lemma = $lemma;
  }
  
  public function getLemma()
  {
    return $this->lemma;
  }
  
  public function setPartOfSpeech(PartOfSpeech $partOfSpeech)
  {
    $this->partOfSpeech = $partOfSpeech;
  }
  
  public function getPartOfSpeech()
  {
    return $this->partOfSpeech;
  }
  
  public function setText(TextSpan $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Token::class, 'Google_Service_CloudNaturalLanguage_Token');
