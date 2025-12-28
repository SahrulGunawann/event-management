<?php


namespace Google\Service\NetworkSecurity;

class ListAddressGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $addressGroupsType = AddressGroup::class;
  protected $addressGroupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAddressGroups($addressGroups)
  {
    $this->addressGroups = $addressGroups;
  }
  
  public function getAddressGroups()
  {
    return $this->addressGroups;
  }
  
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
}


class_alias(ListAddressGroupsResponse::class, 'Google_Service_NetworkSecurity_ListAddressGroupsResponse');
