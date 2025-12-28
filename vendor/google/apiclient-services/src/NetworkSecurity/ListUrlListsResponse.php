<?php


namespace Google\Service\NetworkSecurity;

class ListUrlListsResponse extends \Google\Collection
{
  protected $collection_key = 'urlLists';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $urlListsType = UrlList::class;
  protected $urlListsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setUrlLists($urlLists)
  {
    $this->urlLists = $urlLists;
  }
  
  public function getUrlLists()
  {
    return $this->urlLists;
  }
}


class_alias(ListUrlListsResponse::class, 'Google_Service_NetworkSecurity_ListUrlListsResponse');
