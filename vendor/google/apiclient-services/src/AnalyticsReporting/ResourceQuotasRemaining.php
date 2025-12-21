<?php


namespace Google\Service\AnalyticsReporting;

class ResourceQuotasRemaining extends \Google\Model
{
  
  public $dailyQuotaTokensRemaining;
  
  public $hourlyQuotaTokensRemaining;

  
  public function setDailyQuotaTokensRemaining($dailyQuotaTokensRemaining)
  {
    $this->dailyQuotaTokensRemaining = $dailyQuotaTokensRemaining;
  }
  
  public function getDailyQuotaTokensRemaining()
  {
    return $this->dailyQuotaTokensRemaining;
  }
  
  public function setHourlyQuotaTokensRemaining($hourlyQuotaTokensRemaining)
  {
    $this->hourlyQuotaTokensRemaining = $hourlyQuotaTokensRemaining;
  }
  
  public function getHourlyQuotaTokensRemaining()
  {
    return $this->hourlyQuotaTokensRemaining;
  }
}


class_alias(ResourceQuotasRemaining::class, 'Google_Service_AnalyticsReporting_ResourceQuotasRemaining');
