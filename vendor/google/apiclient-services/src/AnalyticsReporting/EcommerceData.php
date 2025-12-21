<?php


namespace Google\Service\AnalyticsReporting;

class EcommerceData extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $actionType;
  
  public $ecommerceType;
  protected $productsType = ProductData::class;
  protected $productsDataType = 'array';
  protected $transactionType = TransactionData::class;
  protected $transactionDataType = '';

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setEcommerceType($ecommerceType)
  {
    $this->ecommerceType = $ecommerceType;
  }
  
  public function getEcommerceType()
  {
    return $this->ecommerceType;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
  
  public function setTransaction(TransactionData $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(EcommerceData::class, 'Google_Service_AnalyticsReporting_EcommerceData');
