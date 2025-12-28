<?php


namespace Google\Service\Merchant;

class CompetitiveVisibilityBenchmarkView extends \Google\Model
{
  public $categoryBenchmarkVisibilityTrend;
  protected $dateType = Date::class;
  protected $dateDataType = '';
  
  public $reportCategoryId;
  
  public $reportCountryCode;
  
  public $trafficSource;
  public $yourDomainVisibilityTrend;

  public function setCategoryBenchmarkVisibilityTrend($categoryBenchmarkVisibilityTrend)
  {
    $this->categoryBenchmarkVisibilityTrend = $categoryBenchmarkVisibilityTrend;
  }
  public function getCategoryBenchmarkVisibilityTrend()
  {
    return $this->categoryBenchmarkVisibilityTrend;
  }
  
  public function setDate(Date $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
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
  public function setYourDomainVisibilityTrend($yourDomainVisibilityTrend)
  {
    $this->yourDomainVisibilityTrend = $yourDomainVisibilityTrend;
  }
  public function getYourDomainVisibilityTrend()
  {
    return $this->yourDomainVisibilityTrend;
  }
}


class_alias(CompetitiveVisibilityBenchmarkView::class, 'Google_Service_Merchant_CompetitiveVisibilityBenchmarkView');
