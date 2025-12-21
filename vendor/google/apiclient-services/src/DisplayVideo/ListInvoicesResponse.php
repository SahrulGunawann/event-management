<?php


namespace Google\Service\DisplayVideo;

class ListInvoicesResponse extends \Google\Collection
{
  protected $collection_key = 'invoices';
  protected $invoicesType = Invoice::class;
  protected $invoicesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInvoices($invoices)
  {
    $this->invoices = $invoices;
  }
  
  public function getInvoices()
  {
    return $this->invoices;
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


class_alias(ListInvoicesResponse::class, 'Google_Service_DisplayVideo_ListInvoicesResponse');
