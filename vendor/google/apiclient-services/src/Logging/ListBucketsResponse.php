<?php


namespace Google\Service\Logging;

class ListBucketsResponse extends \Google\Collection
{
  protected $collection_key = 'buckets';
  protected $bucketsType = LogBucket::class;
  protected $bucketsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBuckets($buckets)
  {
    $this->buckets = $buckets;
  }
  
  public function getBuckets()
  {
    return $this->buckets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListBucketsResponse::class, 'Google_Service_Logging_ListBucketsResponse');
