<?php


namespace Google\Service\Dfareporting;

class OrderDocumentsListResponse extends \Google\Collection
{
  protected $collection_key = 'orderDocuments';
  
  public $kind;
  
  public $nextPageToken;
  protected $orderDocumentsType = OrderDocument::class;
  protected $orderDocumentsDataType = 'array';

  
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
  
  public function setOrderDocuments($orderDocuments)
  {
    $this->orderDocuments = $orderDocuments;
  }
  
  public function getOrderDocuments()
  {
    return $this->orderDocuments;
  }
}


class_alias(OrderDocumentsListResponse::class, 'Google_Service_Dfareporting_OrderDocumentsListResponse');
