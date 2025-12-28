<?php


namespace Google\Service\Adsense;

class Payment extends \Google\Model
{
  
  public $amount;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $name;

  
  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Payment::class, 'Google_Service_Adsense_Payment');
