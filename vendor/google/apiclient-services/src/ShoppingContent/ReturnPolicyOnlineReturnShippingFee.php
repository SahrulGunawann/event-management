<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicyOnlineReturnShippingFee extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FIXED = 'FIXED';
  
  public const TYPE_CUSTOMER_PAYING_ACTUAL_FEE = 'CUSTOMER_PAYING_ACTUAL_FEE';
  protected $fixedFeeType = PriceAmount::class;
  protected $fixedFeeDataType = '';
  
  public $type;

  
  public function setFixedFee(PriceAmount $fixedFee)
  {
    $this->fixedFee = $fixedFee;
  }
  
  public function getFixedFee()
  {
    return $this->fixedFee;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ReturnPolicyOnlineReturnShippingFee::class, 'Google_Service_ShoppingContent_ReturnPolicyOnlineReturnShippingFee');
