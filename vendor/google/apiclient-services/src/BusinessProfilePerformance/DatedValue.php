<?php


namespace Google\Service\BusinessProfilePerformance;

class DatedValue extends \Google\Model
{
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $value;

  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(DatedValue::class, 'Google_Service_BusinessProfilePerformance_DatedValue');
