<?php


namespace Google\Service\ShoppingContent;

class OrderReportDisbursement extends \Google\Model
{
  protected $disbursementAmountType = Price::class;
  protected $disbursementAmountDataType = '';
  
  public $disbursementCreationDate;
  
  public $disbursementDate;
  
  public $disbursementId;
  
  public $merchantId;

  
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
}


class_alias(OrderReportDisbursement::class, 'Google_Service_ShoppingContent_OrderReportDisbursement');
