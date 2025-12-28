<?php


namespace Google\Service\Monitoring;

class NotificationRateLimit extends \Google\Model
{
  
  public $period;

  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
}


class_alias(NotificationRateLimit::class, 'Google_Service_Monitoring_NotificationRateLimit');
