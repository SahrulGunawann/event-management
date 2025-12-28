<?php


namespace Google\Service\ShoppingContent;

class OrderreportsListDisbursementsResponse extends \Google\Collection
{
  protected $collection_key = 'disbursements';
  protected $disbursementsType = OrderReportDisbursement::class;
  protected $disbursementsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setDisbursements($disbursements)
  {
    $this->disbursements = $disbursements;
  }
  
  public function getDisbursements()
  {
    return $this->disbursements;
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


class_alias(OrderreportsListDisbursementsResponse::class, 'Google_Service_ShoppingContent_OrderreportsListDisbursementsResponse');
