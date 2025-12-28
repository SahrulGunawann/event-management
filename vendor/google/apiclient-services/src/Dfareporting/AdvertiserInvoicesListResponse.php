<?php


namespace Google\Service\Dfareporting;

class AdvertiserInvoicesListResponse extends \Google\Collection
{
  protected $collection_key = 'invoices';
  protected $invoicesType = Invoice::class;
  protected $invoicesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setInvoices($invoices)
  {
    $this->invoices = $invoices;
  }
  
  public function getInvoices()
  {
    return $this->invoices;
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


class_alias(AdvertiserInvoicesListResponse::class, 'Google_Service_Dfareporting_AdvertiserInvoicesListResponse');
