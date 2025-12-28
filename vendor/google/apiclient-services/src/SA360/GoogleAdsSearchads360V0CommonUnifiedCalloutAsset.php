<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonUnifiedCalloutAsset extends \Google\Collection
{
  protected $collection_key = 'adScheduleTargets';
  protected $adScheduleTargetsType = GoogleAdsSearchads360V0CommonAdScheduleInfo::class;
  protected $adScheduleTargetsDataType = 'array';
  
  public $calloutText;
  
  public $endDate;
  
  public $startDate;
  
  public $useSearcherTimeZone;

  
  public function setAdScheduleTargets($adScheduleTargets)
  {
    $this->adScheduleTargets = $adScheduleTargets;
  }
  
  public function getAdScheduleTargets()
  {
    return $this->adScheduleTargets;
  }
  
  public function setCalloutText($calloutText)
  {
    $this->calloutText = $calloutText;
  }
  
  public function getCalloutText()
  {
    return $this->calloutText;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setUseSearcherTimeZone($useSearcherTimeZone)
  {
    $this->useSearcherTimeZone = $useSearcherTimeZone;
  }
  
  public function getUseSearcherTimeZone()
  {
    return $this->useSearcherTimeZone;
  }
}


class_alias(GoogleAdsSearchads360V0CommonUnifiedCalloutAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonUnifiedCalloutAsset');
