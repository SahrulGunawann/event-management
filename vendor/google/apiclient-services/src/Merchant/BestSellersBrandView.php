<?php


namespace Google\Service\Merchant;

class BestSellersBrandView extends \Google\Model
{
  
  public $brand;
  
  public $previousRank;
  
  public $previousRelativeDemand;
  
  public $rank;
  
  public $relativeDemand;
  
  public $relativeDemandChange;
  
  public $reportCategoryId;
  
  public $reportCountryCode;
  protected $reportDateType = Date::class;
  protected $reportDateDataType = '';
  
  public $reportGranularity;

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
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


class_alias(BestSellersBrandView::class, 'Google_Service_Merchant_BestSellersBrandView');
