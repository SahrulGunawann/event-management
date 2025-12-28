<?php


namespace Google\Service\Walletobjects;

class LoyaltyPointsBalance extends \Google\Model
{
  
  public $double;
  
  public $int;
  protected $moneyType = Money::class;
  protected $moneyDataType = '';
  
  public $string;

  public function setDouble($double)
  {
    $this->double = $double;
  }
  public function getDouble()
  {
    return $this->double;
  }
  
  public function setInt($int)
  {
    $this->int = $int;
  }
  
  public function getInt()
  {
    return $this->int;
  }
  
  public function setMoney(Money $money)
  {
    $this->money = $money;
  }
  
  public function getMoney()
  {
    return $this->money;
  }
  
  public function setString($string)
  {
    $this->string = $string;
  }
  
  public function getString()
  {
    return $this->string;
  }
}


class_alias(LoyaltyPointsBalance::class, 'Google_Service_Walletobjects_LoyaltyPointsBalance');
