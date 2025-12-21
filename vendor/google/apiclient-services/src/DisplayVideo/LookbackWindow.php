<?php


namespace Google\Service\DisplayVideo;

class LookbackWindow extends \Google\Model
{
  
  public $clickDays;
  
  public $impressionDays;

  
  public function setClickDays($clickDays)
  {
    $this->clickDays = $clickDays;
  }
  
  public function getClickDays()
  {
    return $this->clickDays;
  }
  
  public function setImpressionDays($impressionDays)
  {
    $this->impressionDays = $impressionDays;
  }
  
  public function getImpressionDays()
  {
    return $this->impressionDays;
  }
}


class_alias(LookbackWindow::class, 'Google_Service_DisplayVideo_LookbackWindow');
