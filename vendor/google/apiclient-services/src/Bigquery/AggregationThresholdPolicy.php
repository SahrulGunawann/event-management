<?php


namespace Google\Service\Bigquery;

class AggregationThresholdPolicy extends \Google\Collection
{
  protected $collection_key = 'privacyUnitColumns';
  
  public $privacyUnitColumns;
  
  public $threshold;

  
  public function setPrivacyUnitColumns($privacyUnitColumns)
  {
    $this->privacyUnitColumns = $privacyUnitColumns;
  }
  
  public function getPrivacyUnitColumns()
  {
    return $this->privacyUnitColumns;
  }
  
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(AggregationThresholdPolicy::class, 'Google_Service_Bigquery_AggregationThresholdPolicy');
