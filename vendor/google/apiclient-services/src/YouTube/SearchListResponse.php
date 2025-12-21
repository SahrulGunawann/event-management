<?php


namespace Google\Service\YouTube;

class SearchListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $etag;
  
  public $eventId;
  protected $itemsType = SearchResult::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  
  public $prevPageToken;
  
  public $regionCode;
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';
  
  public $visitorId;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPageInfo(PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  
  public function setPrevPageToken($prevPageToken)
  {
    $this->prevPageToken = $prevPageToken;
  }
  
  public function getPrevPageToken()
  {
    return $this->prevPageToken;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setTokenPagination(TokenPagination $tokenPagination)
  {
    $this->tokenPagination = $tokenPagination;
  }
  
  public function getTokenPagination()
  {
    return $this->tokenPagination;
  }
  
  public function setVisitorId($visitorId)
  {
    $this->visitorId = $visitorId;
  }
  
  public function getVisitorId()
  {
    return $this->visitorId;
  }
}


class_alias(SearchListResponse::class, 'Google_Service_YouTube_SearchListResponse');
