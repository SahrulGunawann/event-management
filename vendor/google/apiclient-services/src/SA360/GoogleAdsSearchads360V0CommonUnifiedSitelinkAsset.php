<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonUnifiedSitelinkAsset extends \Google\Collection
{
  protected $collection_key = 'adScheduleTargets';
  protected $adScheduleTargetsType = GoogleAdsSearchads360V0CommonAdScheduleInfo::class;
  protected $adScheduleTargetsDataType = 'array';
  
  public $description1;
  
  public $description2;
  
  public $endDate;
  
  public $linkText;
  
  public $mobilePreferred;
  
  public $startDate;
  
  public $trackingId;
  
  public $useSearcherTimeZone;

  
  public function setAdScheduleTargets($adScheduleTargets)
  {
    $this->adScheduleTargets = $adScheduleTargets;
  }
  
  public function getAdScheduleTargets()
  {
    return $this->adScheduleTargets;
  }
  
  public function setDescription1($description1)
  {
    $this->description1 = $description1;
  }
  
  public function getDescription1()
  {
    return $this->description1;
  }
  
  public function setDescription2($description2)
  {
    $this->description2 = $description2;
  }
  
  public function getDescription2()
  {
    return $this->description2;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setLinkText($linkText)
  {
    $this->linkText = $linkText;
  }
  
  public function getLinkText()
  {
    return $this->linkText;
  }
  
  public function setMobilePreferred($mobilePreferred)
  {
    $this->mobilePreferred = $mobilePreferred;
  }
  
  public function getMobilePreferred()
  {
    return $this->mobilePreferred;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setTrackingId($trackingId)
  {
    $this->trackingId = $trackingId;
  }
  
  public function getTrackingId()
  {
    return $this->trackingId;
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


class_alias(GoogleAdsSearchads360V0CommonUnifiedSitelinkAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonUnifiedSitelinkAsset');
