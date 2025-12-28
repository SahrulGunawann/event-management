<?php


namespace Google\Service\PeopleService;

class ListContactGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'contactGroups';
  protected $contactGroupsType = ContactGroup::class;
  protected $contactGroupsDataType = 'array';
  
  public $nextPageToken;
  
  public $nextSyncToken;
  
  public $totalItems;

  
  public function setContactGroups($contactGroups)
  {
    $this->contactGroups = $contactGroups;
  }
  
  public function getContactGroups()
  {
    return $this->contactGroups;
  }
  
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
  
  public function setTotalItems($totalItems)
  {
    $this->totalItems = $totalItems;
  }
  
  public function getTotalItems()
  {
    return $this->totalItems;
  }
}


class_alias(ListContactGroupsResponse::class, 'Google_Service_PeopleService_ListContactGroupsResponse');
