<?php


namespace Google\Service\Merchant;

class CompetitiveVisibilityCompetitorView extends \Google\Model
{
  public $adsOrganicRatio;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $domain;
  public $higherPositionRate;
  
  public $isYourDomain;
  public $pageOverlapRate;
  
  public $rank;
  public $relativeVisibility;
  
  public $reportCategoryId;
  
  public $reportCountryCode;
  
  public $trafficSource;

  public function setAdsOrganicRatio($adsOrganicRatio)
  {
    $this->adsOrganicRatio = $adsOrganicRatio;
  }
  public function getAdsOrganicRatio()
  {
    return $this->adsOrganicRatio;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  public function setHigherPositionRate($higherPositionRate)
  {
    $this->higherPositionRate = $higherPositionRate;
  }
  public function getHigherPositionRate()
  {
    return $this->higherPositionRate;
  }
  
  public function setIsYourDomain($isYourDomain)
  {
    $this->isYourDomain = $isYourDomain;
  }
  
  public function getIsYourDomain()
  {
    return $this->isYourDomain;
  }
  public function setPageOverlapRate($pageOverlapRate)
  {
    $this->pageOverlapRate = $pageOverlapRate;
  }
  public function getPageOverlapRate()
  {
    return $this->pageOverlapRate;
  }
  
  public function setRank($rank)
  {
    $this->rank = $rank;
  }
  
  public function getRank()
  {
    return $this->rank;
  }
  public function setRelativeVisibility($relativeVisibility)
  {
    $this->relativeVisibility = $relativeVisibility;
  }
  public function getRelativeVisibility()
  {
    return $this->relativeVisibility;
  }
  
  public function setReportCategoryId($reportCategoryId)
  {
    $this->reportCategoryId = $reportCategoryId;
  }
  
  public function getReportCategoryId()
  {
    return $this->reportCategoryId;
  }
  
  public function setReportCountryCode($reportCountryCode)
  {
    $this->reportCountryCode = $reportCountryCode;
  }
  
  public function getReportCountryCode()
  {
    return $this->reportCountryCode;
  }
  
  public function setTrafficSource($trafficSource)
  {
    $this->trafficSource = $trafficSource;
  }
  
  public function getTrafficSource()
  {
    return $this->trafficSource;
  }
}


class_alias(CompetitiveVisibilityCompetitorView::class, 'Google_Service_Merchant_CompetitiveVisibilityCompetitorView');
