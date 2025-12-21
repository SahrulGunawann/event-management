<?php


namespace Google\Service\Fitness;

class AggregateResponse extends \Google\Collection
{
  protected $collection_key = 'bucket';
  protected $bucketType = AggregateBucket::class;
  protected $bucketDataType = 'array';

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
}


class_alias(AggregateResponse::class, 'Google_Service_Fitness_AggregateResponse');
