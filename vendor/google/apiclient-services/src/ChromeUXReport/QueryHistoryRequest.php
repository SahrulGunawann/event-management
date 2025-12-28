<?php


namespace Google\Service\ChromeUXReport;

class QueryHistoryRequest extends \Google\Collection
{
  
  public const FORM_FACTOR_ALL_FORM_FACTORS = 'ALL_FORM_FACTORS';
  
  public const FORM_FACTOR_PHONE = 'PHONE';
  
  public const FORM_FACTOR_DESKTOP = 'DESKTOP';
  
  public const FORM_FACTOR_TABLET = 'TABLET';
  protected $collection_key = 'metrics';
  
  public $collectionPeriodCount;
  
  public $formFactor;
  
  public $metrics;
  
  public $origin;
  
  public $url;

  
  public function setCollectionPeriodCount($collectionPeriodCount)
  {
    $this->collectionPeriodCount = $collectionPeriodCount;
  }
  
  public function getCollectionPeriodCount()
  {
    return $this->collectionPeriodCount;
  }
  
  public function setFormFactor($formFactor)
  {
    $this->formFactor = $formFactor;
  }
  
  public function getFormFactor()
  {
    return $this->formFactor;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(QueryHistoryRequest::class, 'Google_Service_ChromeUXReport_QueryHistoryRequest');
