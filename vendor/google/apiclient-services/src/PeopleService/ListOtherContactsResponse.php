<?php


namespace Google\Service\PeopleService;

class ListOtherContactsResponse extends \Google\Collection
{
  protected $collection_key = 'otherContacts';
  
  public $nextPageToken;
  
  public $nextSyncToken;
  protected $otherContactsType = Person::class;
  protected $otherContactsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNextSyncToken($nextSyncToken)
  {
    $this->nextSyncToken = $nextSyncToken;
  }
  
  public function getNextSyncToken()
  {
    return $this->nextSyncToken;
  }
  
  public function setOtherContacts($otherContacts)
  {
    $this->otherContacts = $otherContacts;
  }
  
  public function getOtherContacts()
  {
    return $this->otherContacts;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListOtherContactsResponse::class, 'Google_Service_PeopleService_ListOtherContactsResponse');
