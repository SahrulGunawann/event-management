<?php


namespace Google\Service\ShoppingContent;

class ReturnPolicyOnlineRestockingFee extends \Google\Model
{
  protected $fixedFeeType = PriceAmount::class;
  protected $fixedFeeDataType = '';
  
  public $microPercent;

  
  public function setFixedFee(PriceAmount $fixedFee)
  {
    $this->fixedFee = $fixedFee;
  }
  
  public function getFixedFee()
  {
    return $this->fixedFee;
  }
  
  public function setMicroPercent($microPercent)
  {
    $this->microPercent = $microPercent;
  }
  
  public function getMicroPercent()
  {
    return $this->microPercent;
  }
}


class_alias(ReturnPolicyOnlineRestockingFee::class, 'Google_Service_ShoppingContent_ReturnPolicyOnlineRestockingFee');
