<?php


namespace Google\Service\Merchant;

class NonProductPerformanceView extends \Google\Model
{
  public $clickThroughRate;
  
  public $clicks;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $impressions;
  protected $weekType = Date::class;
  protected $weekDataType = '';

  public function setClickThroughRate($clickThroughRate)
  {
    $this->clickThroughRate = $clickThroughRate;
  }
  public function getClickThroughRate()
  {
    return $this->clickThroughRate;
  }
  
  public function setClicks($clicks)
  {
    $this->clicks = $clicks;
  }
  
  public function getClicks()
  {
    return $this->clicks;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  
  public function getImpressions()
  {
    return $this->impressions;
  }
  
  public function setWeek(Date $week)
  {
    $this->week = $week;
  }
  
  public function getWeek()
  {
    return $this->week;
  }
}


class_alias(NonProductPerformanceView::class, 'Google_Service_Merchant_NonProductPerformanceView');
