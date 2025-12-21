<?php


namespace Google\Service\Dfareporting;

class BillingRatesListResponse extends \Google\Collection
{
  protected $collection_key = 'billingRates';
  protected $billingRatesType = BillingRate::class;
  protected $billingRatesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setBillingRates($billingRates)
  {
    $this->billingRates = $billingRates;
  }
  
  public function getBillingRates()
  {
    return $this->billingRates;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(BillingRatesListResponse::class, 'Google_Service_Dfareporting_BillingRatesListResponse');
