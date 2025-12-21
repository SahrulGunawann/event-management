<?php


namespace Google\Service\NetworkSecurity;

class ListMirroringEndpointGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'mirroringEndpointGroups';
  protected $mirroringEndpointGroupsType = MirroringEndpointGroup::class;
  protected $mirroringEndpointGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMirroringEndpointGroups($mirroringEndpointGroups)
  {
    $this->mirroringEndpointGroups = $mirroringEndpointGroups;
  }
  
  public function getMirroringEndpointGroups()
  {
    return $this->mirroringEndpointGroups;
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


class_alias(ListMirroringEndpointGroupsResponse::class, 'Google_Service_NetworkSecurity_ListMirroringEndpointGroupsResponse');
