<?php


namespace Google\Service\NetworkSecurity;

class ListInterceptEndpointGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'interceptEndpointGroups';
  protected $interceptEndpointGroupsType = InterceptEndpointGroup::class;
  protected $interceptEndpointGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInterceptEndpointGroups($interceptEndpointGroups)
  {
    $this->interceptEndpointGroups = $interceptEndpointGroups;
  }
  
  public function getInterceptEndpointGroups()
  {
    return $this->interceptEndpointGroups;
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


class_alias(ListInterceptEndpointGroupsResponse::class, 'Google_Service_NetworkSecurity_ListInterceptEndpointGroupsResponse');
