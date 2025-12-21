<?php


namespace Google\Service\MigrationCenterAPI;

class AggregationResultHistogram extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = AggregationResultHistogramBucket::class;
  protected $bucketsDataType = 'array';

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
}


class_alias(AggregationResultHistogram::class, 'Google_Service_MigrationCenterAPI_AggregationResultHistogram');
