<?php


namespace Google\Service\NetworkSecurity;

class ListInterceptEndpointGroupAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'interceptEndpointGroupAssociations';
  protected $interceptEndpointGroupAssociationsType = InterceptEndpointGroupAssociation::class;
  protected $interceptEndpointGroupAssociationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInterceptEndpointGroupAssociations($interceptEndpointGroupAssociations)
  {
    $this->interceptEndpointGroupAssociations = $interceptEndpointGroupAssociations;
  }
  
  public function getInterceptEndpointGroupAssociations()
  {
    return $this->interceptEndpointGroupAssociations;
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


class_alias(ListInterceptEndpointGroupAssociationsResponse::class, 'Google_Service_NetworkSecurity_ListInterceptEndpointGroupAssociationsResponse');
