<?php


namespace Google\Service\NetworkServices;

class ListAuthzExtensionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $authzExtensionsType = AuthzExtension::class;
  protected $authzExtensionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAuthzExtensions($authzExtensions)
  {
    $this->authzExtensions = $authzExtensions;
  }
  
  public function getAuthzExtensions()
  {
    return $this->authzExtensions;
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


class_alias(ListAuthzExtensionsResponse::class, 'Google_Service_NetworkServices_ListAuthzExtensionsResponse');
