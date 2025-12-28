<?php


namespace Google\Service\Adsense;

class Site extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_REQUIRES_REVIEW = 'REQUIRES_REVIEW';
  
  public const STATE_GETTING_READY = 'GETTING_READY';
  
  public const STATE_READY = 'READY';
  
  public const STATE_NEEDS_ATTENTION = 'NEEDS_ATTENTION';
  
  public $autoAdsEnabled;
  
  public $domain;
  
  public $name;
  
  public $reportingDimensionId;
  
  public $state;

  
  public function setAutoAdsEnabled($autoAdsEnabled)
  {
    $this->autoAdsEnabled = $autoAdsEnabled;
  }
  
  public function getAutoAdsEnabled()
  {
    return $this->autoAdsEnabled;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportingDimensionId($reportingDimensionId)
  {
    $this->reportingDimensionId = $reportingDimensionId;
  }
  
  public function getReportingDimensionId()
  {
    return $this->reportingDimensionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Site::class, 'Google_Service_Adsense_Site');
