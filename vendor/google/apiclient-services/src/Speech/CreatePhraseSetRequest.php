<?php


namespace Google\Service\Speech;

class CreatePhraseSetRequest extends \Google\Model
{
  protected $phraseSetType = PhraseSet::class;
  protected $phraseSetDataType = '';
  
  public $phraseSetId;

  
  public function setPhraseSet(PhraseSet $phraseSet)
  {
    $this->phraseSet = $phraseSet;
  }
  
  public function getPhraseSet()
  {
    return $this->phraseSet;
  }
  
  public function setPhraseSetId($phraseSetId)
  {
    $this->phraseSetId = $phraseSetId;
  }
  
  public function getPhraseSetId()
  {
    return $this->phraseSetId;
  }
}


class_alias(CreatePhraseSetRequest::class, 'Google_Service_Speech_CreatePhraseSetRequest');
