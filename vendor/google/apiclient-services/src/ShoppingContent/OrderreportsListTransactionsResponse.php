<?php


namespace Google\Service\ShoppingContent;

class OrderreportsListTransactionsResponse extends \Google\Collection
{
  protected $collection_key = 'transactions';
  
  public $kind;
  
  public $nextPageToken;
  protected $transactionsType = OrderReportTransaction::class;
  protected $transactionsDataType = 'array';

  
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
  
  public function setTransactions($transactions)
  {
    $this->transactions = $transactions;
  }
  
  public function getTransactions()
  {
    return $this->transactions;
  }
}


class_alias(OrderreportsListTransactionsResponse::class, 'Google_Service_ShoppingContent_OrderreportsListTransactionsResponse');
