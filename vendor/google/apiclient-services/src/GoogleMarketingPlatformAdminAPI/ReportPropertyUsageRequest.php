<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class ReportPropertyUsageRequest extends \Google\Model
{
  
  public $month;

  
  public function setMonth($month)
  {
    $this->month = $month;
  }
  
  public function getMonth()
  {
    return $this->month;
  }
}


class_alias(ReportPropertyUsageRequest::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_ReportPropertyUsageRequest');
