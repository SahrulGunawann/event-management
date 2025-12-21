<?php


namespace Google\Service\ShoppingContent;

class ListMethodQuotasResponse extends \Google\Collection
{
  protected $collection_key = 'methodQuotas';
  protected $methodQuotasType = MethodQuota::class;
  protected $methodQuotasDataType = 'array';
  
  public $nextPageToken;

  
  public function setMethodQuotas($methodQuotas)
  {
    $this->methodQuotas = $methodQuotas;
  }
  
  public function getMethodQuotas()
  {
    return $this->methodQuotas;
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


class_alias(ListMethodQuotasResponse::class, 'Google_Service_ShoppingContent_ListMethodQuotasResponse');
