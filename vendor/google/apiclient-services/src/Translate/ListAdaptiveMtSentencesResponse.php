<?php


namespace Google\Service\Translate;

class ListAdaptiveMtSentencesResponse extends \Google\Collection
{
  protected $collection_key = 'adaptiveMtSentences';
  protected $adaptiveMtSentencesType = AdaptiveMtSentence::class;
  protected $adaptiveMtSentencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdaptiveMtSentences($adaptiveMtSentences)
  {
    $this->adaptiveMtSentences = $adaptiveMtSentences;
  }
  
  public function getAdaptiveMtSentences()
  {
    return $this->adaptiveMtSentences;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAdaptiveMtSentencesResponse::class, 'Google_Service_Translate_ListAdaptiveMtSentencesResponse');
