<?php


namespace Google\Service\ShoppingContent;

class OrderReportTransaction extends \Google\Model
{
  protected $disbursementAmountType = Price::class;
  protected $disbursementAmountDataType = '';
  
  public $disbursementCreationDate;
  
  public $disbursementDate;
  
  public $disbursementId;
  
  public $merchantId;
  
  public $merchantOrderId;
  
  public $orderId;
  protected $productAmountType = ProductAmount::class;
  protected $productAmountDataType = '';
  
  public $transactionDate;

  
  public function setDisbursementAmount(Price $disbursementAmount)
  {
    $this->disbursementAmount = $disbursementAmount;
  }
  
  public function getDisbursementAmount()
  {
    return $this->disbursementAmount;
  }
  
  public function setDisbursementCreationDate($disbursementCreationDate)
  {
    $this->disbursementCreationDate = $disbursementCreationDate;
  }
  
  public function getDisbursementCreationDate()
  {
    return $this->disbursementCreationDate;
  }
  
  public function setDisbursementDate($disbursementDate)
  {
    $this->disbursementDate = $disbursementDate;
  }
  
  public function getDisbursementDate()
  {
    return $this->disbursementDate;
  }
  
  public function setDisbursementId($disbursementId)
  {
    $this->disbursementId = $disbursementId;
  }
  
  public function getDisbursementId()
  {
    return $this->disbursementId;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setMerchantOrderId($merchantOrderId)
  {
    $this->merchantOrderId = $merchantOrderId;
  }
  
  public function getMerchantOrderId()
  {
    return $this->merchantOrderId;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setProductAmount(ProductAmount $productAmount)
  {
    $this->productAmount = $productAmount;
  }
  
  public function getProductAmount()
  {
    return $this->productAmount;
  }
  
  public function setTransactionDate($transactionDate)
  {
    $this->transactionDate = $transactionDate;
  }
  
  public function getTransactionDate()
  {
    return $this->transactionDate;
  }
}


class_alias(OrderReportTransaction::class, 'Google_Service_ShoppingContent_OrderReportTransaction');
