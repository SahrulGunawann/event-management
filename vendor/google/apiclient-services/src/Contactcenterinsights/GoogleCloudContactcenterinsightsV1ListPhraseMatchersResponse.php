<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListPhraseMatchersResponse extends \Google\Collection
{
  protected $collection_key = 'phraseMatchers';
  
  public $nextPageToken;
  protected $phraseMatchersType = GoogleCloudContactcenterinsightsV1PhraseMatcher::class;
  protected $phraseMatchersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPhraseMatchers($phraseMatchers)
  {
    $this->phraseMatchers = $phraseMatchers;
  }
  
  public function getPhraseMatchers()
  {
    return $this->phraseMatchers;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListPhraseMatchersResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListPhraseMatchersResponse');
