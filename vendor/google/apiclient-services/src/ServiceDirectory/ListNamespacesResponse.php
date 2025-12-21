<?php


namespace Google\Service\ServiceDirectory;

class ListNamespacesResponse extends \Google\Collection
{
  protected $collection_key = 'namespaces';
  protected $namespacesType = ServicedirectoryNamespace::class;
  protected $namespacesDataType = 'array';
  
  public $nextPageToken;

  
  public function setNamespaces($namespaces)
  {
    $this->namespaces = $namespaces;
  }
  
  public function getNamespaces()
  {
    return $this->namespaces;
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


class_alias(ListNamespacesResponse::class, 'Google_Service_ServiceDirectory_ListNamespacesResponse');
