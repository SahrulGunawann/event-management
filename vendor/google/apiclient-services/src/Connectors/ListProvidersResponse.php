<?php


namespace Google\Service\Connectors;

class ListProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $providersType = Provider::class;
  protected $providersDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProviders($providers)
  {
    $this->providers = $providers;
  }
  
  public function getProviders()
  {
    return $this->providers;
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


class_alias(ListProvidersResponse::class, 'Google_Service_Connectors_ListProvidersResponse');
