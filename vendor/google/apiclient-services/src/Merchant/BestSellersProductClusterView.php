<?php


namespace Google\Service\Merchant;

class BestSellersProductClusterView extends \Google\Collection
{
  protected $collection_key = 'variantGtins';
  
  public $brand;
  
  public $brandInventoryStatus;
  
  public $categoryL1;
  
  public $categoryL2;
  
  public $categoryL3;
  
  public $categoryL4;
  
  public $categoryL5;
  
  public $inventoryStatus;
  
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
  
  public $title;
  
  public $variantGtins;

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setBrandInventoryStatus($brandInventoryStatus)
  {
    $this->brandInventoryStatus = $brandInventoryStatus;
  }
  
  public function getBrandInventoryStatus()
  {
    return $this->brandInventoryStatus;
  }
  
  public function setCategoryL1($categoryL1)
  {
    $this->categoryL1 = $categoryL1;
  }
  
  public function getCategoryL1()
  {
    return $this->categoryL1;
  }
  
  public function setCategoryL2($categoryL2)
  {
    $this->categoryL2 = $categoryL2;
  }
  
  public function getCategoryL2()
  {
    return $this->categoryL2;
  }
  
  public function setCategoryL3($categoryL3)
  {
    $this->categoryL3 = $categoryL3;
  }
  
  public function getCategoryL3()
  {
    return $this->categoryL3;
  }
  
  public function setCategoryL4($categoryL4)
  {
    $this->categoryL4 = $categoryL4;
  }
  
  public function getCategoryL4()
  {
    return $this->categoryL4;
  }
  
  public function setCategoryL5($categoryL5)
  {
    $this->categoryL5 = $categoryL5;
  }
  
  public function getCategoryL5()
  {
    return $this->categoryL5;
  }
  
  public function setInventoryStatus($inventoryStatus)
  {
    $this->inventoryStatus = $inventoryStatus;
  }
  
  public function getInventoryStatus()
  {
    return $this->inventoryStatus;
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
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVariantGtins($variantGtins)
  {
    $this->variantGtins = $variantGtins;
  }
  
  public function getVariantGtins()
  {
    return $this->variantGtins;
  }
}


class_alias(BestSellersProductClusterView::class, 'Google_Service_Merchant_BestSellersProductClusterView');
