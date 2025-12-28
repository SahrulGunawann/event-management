<?php


namespace Google\Service\AccessContextManager;

class ListGcpUserAccessBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'gcpUserAccessBindings';
  protected $gcpUserAccessBindingsType = GcpUserAccessBinding::class;
  protected $gcpUserAccessBindingsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGcpUserAccessBindings($gcpUserAccessBindings)
  {
    $this->gcpUserAccessBindings = $gcpUserAccessBindings;
  }
  
  public function getGcpUserAccessBindings()
  {
    return $this->gcpUserAccessBindings;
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


class_alias(ListGcpUserAccessBindingsResponse::class, 'Google_Service_AccessContextManager_ListGcpUserAccessBindingsResponse');
