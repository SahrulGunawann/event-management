<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1DeviceAueCountReport extends \Google\Model
{
  
  public const AUE_MONTH_MONTH_UNSPECIFIED = 'MONTH_UNSPECIFIED';
  
  public const AUE_MONTH_JANUARY = 'JANUARY';
  
  public const AUE_MONTH_FEBRUARY = 'FEBRUARY';
  
  public const AUE_MONTH_MARCH = 'MARCH';
  
  public const AUE_MONTH_APRIL = 'APRIL';
  
  public const AUE_MONTH_MAY = 'MAY';
  
  public const AUE_MONTH_JUNE = 'JUNE';
  
  public const AUE_MONTH_JULY = 'JULY';
  
  public const AUE_MONTH_AUGUST = 'AUGUST';
  
  public const AUE_MONTH_SEPTEMBER = 'SEPTEMBER';
  
  public const AUE_MONTH_OCTOBER = 'OCTOBER';
  
  public const AUE_MONTH_NOVEMBER = 'NOVEMBER';
  
  public const AUE_MONTH_DECEMBER = 'DECEMBER';
  
  public $aueMonth;
  
  public $aueYear;
  
  public $count;
  
  public $expired;
  
  public $model;

  
  public function setAueMonth($aueMonth)
  {
    $this->aueMonth = $aueMonth;
  }
  
  public function getAueMonth()
  {
    return $this->aueMonth;
  }
  
  public function setAueYear($aueYear)
  {
    $this->aueYear = $aueYear;
  }
  
  public function getAueYear()
  {
    return $this->aueYear;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setExpired($expired)
  {
    $this->expired = $expired;
  }
  
  public function getExpired()
  {
    return $this->expired;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleChromeManagementV1DeviceAueCountReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1DeviceAueCountReport');
