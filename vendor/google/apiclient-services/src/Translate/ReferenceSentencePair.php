<?php


namespace Google\Service\Translate;

class ReferenceSentencePair extends \Google\Model
{
  
  public $sourceSentence;
  
  public $targetSentence;

  
  public function setSourceSentence($sourceSentence)
  {
    $this->sourceSentence = $sourceSentence;
  }
  
  public function getSourceSentence()
  {
    return $this->sourceSentence;
  }
  
  public function setTargetSentence($targetSentence)
  {
    $this->targetSentence = $targetSentence;
  }
  
  public function getTargetSentence()
  {
    return $this->targetSentence;
  }
}


class_alias(ReferenceSentencePair::class, 'Google_Service_Translate_ReferenceSentencePair');
