<?php


namespace Google\Service\Networkconnectivity;

class ListServiceConnectionTokensResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceConnectionTokensType = ServiceConnectionToken::class;
  protected $serviceConnectionTokensDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceConnectionTokens($serviceConnectionTokens)
  {
    $this->serviceConnectionTokens = $serviceConnectionTokens;
  }
  
  public function getServiceConnectionTokens()
  {
    return $this->serviceConnectionTokens;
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


class_alias(ListServiceConnectionTokensResponse::class, 'Google_Service_Networkconnectivity_ListServiceConnectionTokensResponse');
