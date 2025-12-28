<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationHistogram extends \Google\Collection
{
  protected $collection_key = 'lowerBounds';
  
  public $lowerBounds;

  public function setLowerBounds($lowerBounds)
  {
    $this->lowerBounds = $lowerBounds;
  }
  public function getLowerBounds()
  {
    return $this->lowerBounds;
  }
}


class_alias(AggregationHistogram::class, 'Google_Service_MigrationCenterAPI_AggregationHistogram');
