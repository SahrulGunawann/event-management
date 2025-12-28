<?php


namespace Google\Service\PagespeedInsights;

class Categories extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "bestPractices" => "best-practices",
  ];
  protected $accessibilityType = LighthouseCategoryV5::class;
  protected $accessibilityDataType = '';
  protected $bestPracticesType = LighthouseCategoryV5::class;
  protected $bestPracticesDataType = '';
  protected $performanceType = LighthouseCategoryV5::class;
  protected $performanceDataType = '';
  protected $pwaType = LighthouseCategoryV5::class;
  protected $pwaDataType = '';
  protected $seoType = LighthouseCategoryV5::class;
  protected $seoDataType = '';

  
  public function setAccessibility(LighthouseCategoryV5 $accessibility)
  {
    $this->accessibility = $accessibility;
  }
  
  public function getAccessibility()
  {
    return $this->accessibility;
  }
  
  public function setBestPractices(LighthouseCategoryV5 $bestPractices)
  {
    $this->bestPractices = $bestPractices;
  }
  
  public function getBestPractices()
  {
    return $this->bestPractices;
  }
  
  public function setPerformance(LighthouseCategoryV5 $performance)
  {
    $this->performance = $performance;
  }
  
  public function getPerformance()
  {
    return $this->performance;
  }
  
  public function setPwa(LighthouseCategoryV5 $pwa)
  {
    $this->pwa = $pwa;
  }
  
  public function getPwa()
  {
    return $this->pwa;
  }
  
  public function setSeo(LighthouseCategoryV5 $seo)
  {
    $this->seo = $seo;
  }
  
  public function getSeo()
  {
    return $this->seo;
  }
}


class_alias(Categories::class, 'Google_Service_PagespeedInsights_Categories');
