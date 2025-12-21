<?php


namespace Google\Service\StorageBatchOperations;

class BucketList extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = Bucket::class;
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


class_alias(BucketList::class, 'Google_Service_StorageBatchOperations_BucketList');
