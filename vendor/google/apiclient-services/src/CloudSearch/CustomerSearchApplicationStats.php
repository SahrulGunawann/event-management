<?php


namespace Google\Service\CloudSearch;

class CustomerSearchApplicationStats extends \Google\Model
{
  
  public $count;
  protected $dateType = Date::class;
  protected $dateDataType = '';

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(CustomerSearchApplicationStats::class, 'Google_Service_CloudSearch_CustomerSearchApplicationStats');
