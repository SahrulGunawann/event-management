<?php


namespace Google\Service\PagespeedInsights;

class PagespeedApiLoadingExperienceV5 extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "initialUrl" => "initial_url",
        "originFallback" => "origin_fallback",
        "overallCategory" => "overall_category",
  ];
  
  public $id;
  
  public $initialUrl;
  protected $metricsType = UserPageLoadMetricV5::class;
  protected $metricsDataType = 'map';
  
  public $originFallback;
  
  public $overallCategory;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInitialUrl($initialUrl)
  {
    $this->initialUrl = $initialUrl;
  }
  
  public function getInitialUrl()
  {
    return $this->initialUrl;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOriginFallback($originFallback)
  {
    $this->originFallback = $originFallback;
  }
  
  public function getOriginFallback()
  {
    return $this->originFallback;
  }
  
  public function setOverallCategory($overallCategory)
  {
    $this->overallCategory = $overallCategory;
  }
  
  public function getOverallCategory()
  {
    return $this->overallCategory;
  }
}


class_alias(PagespeedApiLoadingExperienceV5::class, 'Google_Service_PagespeedInsights_PagespeedApiLoadingExperienceV5');
