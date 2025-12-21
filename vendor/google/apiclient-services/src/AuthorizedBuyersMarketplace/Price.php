<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class Price extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CPM = 'CPM';
  
  public const TYPE_CPD = 'CPD';
  protected $amountType = Money::class;
  protected $amountDataType = '';
  
  public $type;

  
  public function setAmount(Money $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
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


class_alias(Price::class, 'Google_Service_AuthorizedBuyersMarketplace_Price');
