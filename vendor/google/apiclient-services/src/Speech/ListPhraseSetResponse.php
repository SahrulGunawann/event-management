<?php


namespace Google\Service\Speech;

class ListPhraseSetResponse extends \Google\Collection
{
  protected $collection_key = 'phraseSets';
  
  public $nextPageToken;
  protected $phraseSetsType = PhraseSet::class;
  protected $phraseSetsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListPhraseSetResponse::class, 'Google_Service_Speech_ListPhraseSetResponse');
