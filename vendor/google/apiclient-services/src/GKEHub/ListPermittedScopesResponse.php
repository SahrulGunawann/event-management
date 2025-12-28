<?php


namespace Google\Service\GKEHub;

class ListPermittedScopesResponse extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $nextPageToken;
  protected $scopesType = Scope::class;
  protected $scopesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
}


class_alias(ListPermittedScopesResponse::class, 'Google_Service_GKEHub_ListPermittedScopesResponse');
