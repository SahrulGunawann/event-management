<?php


namespace Google\Service\ShoppingContent;

class CompetitiveVisibility extends \Google\Model
{
  
  public const TRAFFIC_SOURCE_UNKNOWN = 'UNKNOWN';
  
  public const TRAFFIC_SOURCE_ORGANIC = 'ORGANIC';
  
  public const TRAFFIC_SOURCE_ADS = 'ADS';
  
  public const TRAFFIC_SOURCE_ALL = 'ALL';
  
  public $adsOrganicRatio;
  
  public $categoryBenchmarkVisibilityTrend;
  
  public $categoryId;
  
  public $countryCode;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $domain;
  
  public $higherPositionRate;
  
  public $isYourDomain;
  
  public $pageOverlapRate;
  
  public $rank;
  
  public $relativeVisibility;
  
  public $trafficSource;
  
  public $yourDomainVisibilityTrend;

  public function setAdsOrganicRatio($adsOrganicRatio)
  {
    $this->adsOrganicRatio = $adsOrganicRatio;
  }
  public function getAdsOrganicRatio()
  {
    return $this->adsOrganicRatio;
  }
  public function setCategoryBenchmarkVisibilityTrend($categoryBenchmarkVisibilityTrend)
  {
    $this->categoryBenchmarkVisibilityTrend = $categoryBenchmarkVisibilityTrend;
  }
  public function getCategoryBenchmarkVisibilityTrend()
  {
    return $this->categoryBenchmarkVisibilityTrend;
  }
  
  public function setCategoryId($categoryId)
  {
    $this->categoryId = $categoryId;
  }
  
  public function getCategoryId()
  {
    return $this->categoryId;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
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
  
  public function setTrafficSource($trafficSource)
  {
    $this->trafficSource = $trafficSource;
  }
  
  public function getTrafficSource()
  {
    return $this->trafficSource;
  }
  public function setYourDomainVisibilityTrend($yourDomainVisibilityTrend)
  {
    $this->yourDomainVisibilityTrend = $yourDomainVisibilityTrend;
  }
  public function getYourDomainVisibilityTrend()
  {
    return $this->yourDomainVisibilityTrend;
  }
}


class_alias(CompetitiveVisibility::class, 'Google_Service_ShoppingContent_CompetitiveVisibility');
