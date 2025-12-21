<?php


namespace Google\Service\DisplayVideo;

class ListNegativeKeywordsResponse extends \Google\Collection
{
  protected $collection_key = 'negativeKeywords';
  protected $negativeKeywordsType = NegativeKeyword::class;
  protected $negativeKeywordsDataType = 'array';
  
  public $nextPageToken;

  
  public function setNegativeKeywords($negativeKeywords)
  {
    $this->negativeKeywords = $negativeKeywords;
  }
  
  public function getNegativeKeywords()
  {
    return $this->negativeKeywords;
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


class_alias(ListNegativeKeywordsResponse::class, 'Google_Service_DisplayVideo_ListNegativeKeywordsResponse');
