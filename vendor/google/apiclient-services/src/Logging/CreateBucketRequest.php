<?php


namespace Google\Service\Logging;

class CreateBucketRequest extends \Google\Model
{
  protected $bucketType = LogBucket::class;
  protected $bucketDataType = '';
  
  public $bucketId;
  
  public $parent;

  
  public function setBucket(LogBucket $bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setBucketId($bucketId)
  {
    $this->bucketId = $bucketId;
  }
  
  public function getBucketId()
  {
    return $this->bucketId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateBucketRequest::class, 'Google_Service_Logging_CreateBucketRequest');
