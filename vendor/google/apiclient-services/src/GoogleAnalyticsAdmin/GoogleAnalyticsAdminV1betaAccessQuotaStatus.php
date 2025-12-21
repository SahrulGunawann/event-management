<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessQuotaStatus extends \Google\Model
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


class_alias(GoogleAnalyticsAdminV1betaAccessQuotaStatus::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessQuotaStatus');
