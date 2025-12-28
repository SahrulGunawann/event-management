<?php


namespace Google\Service\ShoppingContent;

class ReturnPricingInfo extends \Google\Model
{
  
  public $chargeReturnShippingFee;
  protected $maxReturnShippingFeeType = MonetaryAmount::class;
  protected $maxReturnShippingFeeDataType = '';
  protected $refundableItemsTotalAmountType = MonetaryAmount::class;
  protected $refundableItemsTotalAmountDataType = '';
  protected $refundableShippingAmountType = MonetaryAmount::class;
  protected $refundableShippingAmountDataType = '';
  protected $totalRefundedAmountType = MonetaryAmount::class;
  protected $totalRefundedAmountDataType = '';

  
  public function setChargeReturnShippingFee($chargeReturnShippingFee)
  {
    $this->chargeReturnShippingFee = $chargeReturnShippingFee;
  }
  
  public function getChargeReturnShippingFee()
  {
    return $this->chargeReturnShippingFee;
  }
  
  public function setMaxReturnShippingFee(MonetaryAmount $maxReturnShippingFee)
  {
    $this->maxReturnShippingFee = $maxReturnShippingFee;
  }
  
  public function getMaxReturnShippingFee()
  {
    return $this->maxReturnShippingFee;
  }
  
  public function setRefundableItemsTotalAmount(MonetaryAmount $refundableItemsTotalAmount)
  {
    $this->refundableItemsTotalAmount = $refundableItemsTotalAmount;
  }
  
  public function getRefundableItemsTotalAmount()
  {
    return $this->refundableItemsTotalAmount;
  }
  
  public function setRefundableShippingAmount(MonetaryAmount $refundableShippingAmount)
  {
    $this->refundableShippingAmount = $refundableShippingAmount;
  }
  
  public function getRefundableShippingAmount()
  {
    return $this->refundableShippingAmount;
  }
  
  public function setTotalRefundedAmount(MonetaryAmount $totalRefundedAmount)
  {
    $this->totalRefundedAmount = $totalRefundedAmount;
  }
  
  public function getTotalRefundedAmount()
  {
    return $this->totalRefundedAmount;
  }
}


class_alias(ReturnPricingInfo::class, 'Google_Service_ShoppingContent_ReturnPricingInfo');
