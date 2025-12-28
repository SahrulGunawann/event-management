<?php


namespace Google\Service\ShoppingContent;

class BestSellers extends \Google\Model
{
  
  public const PREVIOUS_RELATIVE_DEMAND_RELATIVE_DEMAND_UNSPECIFIED = 'RELATIVE_DEMAND_UNSPECIFIED';
  
  public const PREVIOUS_RELATIVE_DEMAND_VERY_LOW = 'VERY_LOW';
  
  public const PREVIOUS_RELATIVE_DEMAND_LOW = 'LOW';
  
  public const PREVIOUS_RELATIVE_DEMAND_MEDIUM = 'MEDIUM';
  
  public const PREVIOUS_RELATIVE_DEMAND_HIGH = 'HIGH';
  
  public const PREVIOUS_RELATIVE_DEMAND_VERY_HIGH = 'VERY_HIGH';
  
  public const RELATIVE_DEMAND_RELATIVE_DEMAND_UNSPECIFIED = 'RELATIVE_DEMAND_UNSPECIFIED';
  
  public const RELATIVE_DEMAND_VERY_LOW = 'VERY_LOW';
  
  public const RELATIVE_DEMAND_LOW = 'LOW';
  
  public const RELATIVE_DEMAND_MEDIUM = 'MEDIUM';
  
  public const RELATIVE_DEMAND_HIGH = 'HIGH';
  
  public const RELATIVE_DEMAND_VERY_HIGH = 'VERY_HIGH';
  
  public const RELATIVE_DEMAND_CHANGE_RELATIVE_DEMAND_CHANGE_TYPE_UNSPECIFIED = 'RELATIVE_DEMAND_CHANGE_TYPE_UNSPECIFIED';
  
  public const RELATIVE_DEMAND_CHANGE_SINKER = 'SINKER';
  
  public const RELATIVE_DEMAND_CHANGE_FLAT = 'FLAT';
  
  public const RELATIVE_DEMAND_CHANGE_RISER = 'RISER';
  
  public const REPORT_GRANULARITY_REPORT_GRANULARITY_UNSPECIFIED = 'REPORT_GRANULARITY_UNSPECIFIED';
  
  public const REPORT_GRANULARITY_WEEKLY = 'WEEKLY';
  
  public const REPORT_GRANULARITY_MONTHLY = 'MONTHLY';
  
  public $categoryId;
  
  public $countryCode;
  
  public $previousRank;
  
  public $previousRelativeDemand;
  
  public $rank;
  
  public $relativeDemand;
  
  public $relativeDemandChange;
  protected $reportDateType = Date::class;
  protected $reportDateDataType = '';
  
  public $reportGranularity;

  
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
  
  public function setPreviousRank($previousRank)
  {
    $this->previousRank = $previousRank;
  }
  
  public function getPreviousRank()
  {
    return $this->previousRank;
  }
  
  public function setPreviousRelativeDemand($previousRelativeDemand)
  {
    $this->previousRelativeDemand = $previousRelativeDemand;
  }
  
  public function getPreviousRelativeDemand()
  {
    return $this->previousRelativeDemand;
  }
  
  public function setRank($rank)
  {
    $this->rank = $rank;
  }
  
  public function getRank()
  {
    return $this->rank;
  }
  
  public function setRelativeDemand($relativeDemand)
  {
    $this->relativeDemand = $relativeDemand;
  }
  
  public function getRelativeDemand()
  {
    return $this->relativeDemand;
  }
  
  public function setRelativeDemandChange($relativeDemandChange)
  {
    $this->relativeDemandChange = $relativeDemandChange;
  }
  
  public function getRelativeDemandChange()
  {
    return $this->relativeDemandChange;
  }
  
  public function setReportDate(Date $reportDate)
  {
    $this->reportDate = $reportDate;
  }
  
  public function getReportDate()
  {
    return $this->reportDate;
  }
  
  public function setReportGranularity($reportGranularity)
  {
    $this->reportGranularity = $reportGranularity;
  }
  
  public function getReportGranularity()
  {
    return $this->reportGranularity;
  }
}


class_alias(BestSellers::class, 'Google_Service_ShoppingContent_BestSellers');
