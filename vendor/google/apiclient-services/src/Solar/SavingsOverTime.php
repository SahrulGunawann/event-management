<?php


namespace Google\Service\Solar;

class SavingsOverTime extends \Google\Model
{
  
  public $financiallyViable;
  protected $presentValueOfSavingsLifetimeType = Money::class;
  protected $presentValueOfSavingsLifetimeDataType = '';
  protected $presentValueOfSavingsYear20Type = Money::class;
  protected $presentValueOfSavingsYear20DataType = '';
  protected $savingsLifetimeType = Money::class;
  protected $savingsLifetimeDataType = '';
  protected $savingsYear1Type = Money::class;
  protected $savingsYear1DataType = '';
  protected $savingsYear20Type = Money::class;
  protected $savingsYear20DataType = '';

  
  public function setFinanciallyViable($financiallyViable)
  {
    $this->financiallyViable = $financiallyViable;
  }
  
  public function getFinanciallyViable()
  {
    return $this->financiallyViable;
  }
  
  public function setPresentValueOfSavingsLifetime(Money $presentValueOfSavingsLifetime)
  {
    $this->presentValueOfSavingsLifetime = $presentValueOfSavingsLifetime;
  }
  
  public function getPresentValueOfSavingsLifetime()
  {
    return $this->presentValueOfSavingsLifetime;
  }
  
  public function setPresentValueOfSavingsYear20(Money $presentValueOfSavingsYear20)
  {
    $this->presentValueOfSavingsYear20 = $presentValueOfSavingsYear20;
  }
  
  public function getPresentValueOfSavingsYear20()
  {
    return $this->presentValueOfSavingsYear20;
  }
  
  public function setSavingsLifetime(Money $savingsLifetime)
  {
    $this->savingsLifetime = $savingsLifetime;
  }
  
  public function getSavingsLifetime()
  {
    return $this->savingsLifetime;
  }
  
  public function setSavingsYear1(Money $savingsYear1)
  {
    $this->savingsYear1 = $savingsYear1;
  }
  
  public function getSavingsYear1()
  {
    return $this->savingsYear1;
  }
  
  public function setSavingsYear20(Money $savingsYear20)
  {
    $this->savingsYear20 = $savingsYear20;
  }
  
  public function getSavingsYear20()
  {
    return $this->savingsYear20;
  }
}


class_alias(SavingsOverTime::class, 'Google_Service_Solar_SavingsOverTime');
