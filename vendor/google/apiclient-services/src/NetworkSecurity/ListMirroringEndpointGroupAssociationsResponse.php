<?php


namespace Google\Service\NetworkSecurity;

class ListMirroringEndpointGroupAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'mirroringEndpointGroupAssociations';
  protected $mirroringEndpointGroupAssociationsType = MirroringEndpointGroupAssociation::class;
  protected $mirroringEndpointGroupAssociationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMirroringEndpointGroupAssociations($mirroringEndpointGroupAssociations)
  {
    $this->mirroringEndpointGroupAssociations = $mirroringEndpointGroupAssociations;
  }
  
  public function getMirroringEndpointGroupAssociations()
  {
    return $this->mirroringEndpointGroupAssociations;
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


class_alias(ListMirroringEndpointGroupAssociationsResponse::class, 'Google_Service_NetworkSecurity_ListMirroringEndpointGroupAssociationsResponse');
