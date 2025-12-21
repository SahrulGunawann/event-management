<?php


namespace Google\Service\SaaSServiceManagement;

class ListSaasResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $saasType = Saas::class;
  protected $saasDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSaas($saas)
  {
    $this->saas = $saas;
  }
  
  public function getSaas()
  {
    return $this->saas;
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


class_alias(ListSaasResponse::class, 'Google_Service_SaaSServiceManagement_ListSaasResponse');
