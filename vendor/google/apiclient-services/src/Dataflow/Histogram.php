<?php


namespace Google\Service\Dataflow;

class Histogram extends \Google\Collection
{
  protected $collection_key = 'bucketCounts';
  
  public $bucketCounts;
  
  public $firstBucketOffset;

  
  public function setBucketCounts($bucketCounts)
  {
    $this->bucketCounts = $bucketCounts;
  }
  
  public function getBucketCounts()
  {
    return $this->bucketCounts;
  }
  
  public function setFirstBucketOffset($firstBucketOffset)
  {
    $this->firstBucketOffset = $firstBucketOffset;
  }
  
  public function getFirstBucketOffset()
  {
    return $this->firstBucketOffset;
  }
}


class_alias(Histogram::class, 'Google_Service_Dataflow_Histogram');
