<?php


namespace Google\Service\ShoppingContent;

class ListBusinessMessagesLinksResponse extends \Google\Collection
{
  protected $collection_key = 'businessMessagesLinks';
  
  public $businessMessagesLinks;
  protected $businessMessagesLinksType = BusinessMessagesLink::class;
  protected $businessMessagesLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setBusinessMessagesLinks($businessMessagesLinks)
  {
    $this->businessMessagesLinks = $businessMessagesLinks;
  }
  
  public function getBusinessMessagesLinks()
  {
    return $this->businessMessagesLinks;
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


class_alias(ListBusinessMessagesLinksResponse::class, 'Google_Service_ShoppingContent_ListBusinessMessagesLinksResponse');
