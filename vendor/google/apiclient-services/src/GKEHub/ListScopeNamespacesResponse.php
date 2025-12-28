<?php


namespace Google\Service\GKEHub;

class ListScopeNamespacesResponse extends \Google\Collection
{
  protected $collection_key = 'scopeNamespaces';
  
  public $nextPageToken;
  protected $scopeNamespacesType = GkehubNamespace::class;
  protected $scopeNamespacesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScopeNamespaces($scopeNamespaces)
  {
    $this->scopeNamespaces = $scopeNamespaces;
  }
  
  public function getScopeNamespaces()
  {
    return $this->scopeNamespaces;
  }
}


class_alias(ListScopeNamespacesResponse::class, 'Google_Service_GKEHub_ListScopeNamespacesResponse');
