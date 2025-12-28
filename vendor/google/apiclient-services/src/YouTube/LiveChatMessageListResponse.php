<?php


namespace Google\Service\YouTube;

class LiveChatMessageListResponse extends \Google\Collection
{
  protected $collection_key = 'items';
  protected $activePollItemType = LiveChatMessage::class;
  protected $activePollItemDataType = '';
  
  public $etag;
  
  public $eventId;
  protected $itemsType = LiveChatMessage::class;
  protected $itemsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;
  
  public $offlineAt;
  protected $pageInfoType = PageInfo::class;
  protected $pageInfoDataType = '';
  
  public $pollingIntervalMillis;
  protected $tokenPaginationType = TokenPagination::class;
  protected $tokenPaginationDataType = '';
  
  public $visitorId;

  
  public function setActivePollItem(LiveChatMessage $activePollItem)
  {
    $this->activePollItem = $activePollItem;
  }
  
  public function getActivePollItem()
  {
    return $this->activePollItem;
  }
  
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
  
  public function setOfflineAt($offlineAt)
  {
    $this->offlineAt = $offlineAt;
  }
  
  public function getOfflineAt()
  {
    return $this->offlineAt;
  }
  
  public function setPageInfo(PageInfo $pageInfo)
  {
    $this->pageInfo = $pageInfo;
  }
  
  public function getPageInfo()
  {
    return $this->pageInfo;
  }
  
  public function setPollingIntervalMillis($pollingIntervalMillis)
  {
    $this->pollingIntervalMillis = $pollingIntervalMillis;
  }
  
  public function getPollingIntervalMillis()
  {
    return $this->pollingIntervalMillis;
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


class_alias(LiveChatMessageListResponse::class, 'Google_Service_YouTube_LiveChatMessageListResponse');
