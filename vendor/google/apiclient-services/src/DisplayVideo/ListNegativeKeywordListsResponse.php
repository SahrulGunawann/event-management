<?php


namespace Google\Service\DisplayVideo;

class ListNegativeKeywordListsResponse extends \Google\Collection
{
  protected $collection_key = 'negativeKeywordLists';
  protected $negativeKeywordListsType = NegativeKeywordList::class;
  protected $negativeKeywordListsDataType = 'array';
  
  public $nextPageToken;

  
  public function setNegativeKeywordLists($negativeKeywordLists)
  {
    $this->negativeKeywordLists = $negativeKeywordLists;
  }
  
  public function getNegativeKeywordLists()
  {
    return $this->negativeKeywordLists;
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


class_alias(ListNegativeKeywordListsResponse::class, 'Google_Service_DisplayVideo_ListNegativeKeywordListsResponse');
