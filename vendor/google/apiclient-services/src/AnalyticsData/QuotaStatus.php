<?php


namespace Google\Service\AnalyticsData;

class QuotaStatus extends \Google\Model
{
  
  public $consumed;
  
  public $remaining;

  
  public function setConsumed($consumed)
  {
    $this->consumed = $consumed;
  }
  
  public function getConsumed()
  {
    return $this->consumed;
  }
  
  public function setRemaining($remaining)
  {
    $this->remaining = $remaining;
  }
  
  public function getRemaining()
  {
    return $this->remaining;
  }
}


class_alias(QuotaStatus::class, 'Google_Service_AnalyticsData_QuotaStatus');
