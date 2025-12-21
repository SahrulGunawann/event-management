<?php


namespace Google\Service\NetworkManagement;

class StorageBucketInfo extends \Google\Model
{
  
  public $bucket;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
}


class_alias(StorageBucketInfo::class, 'Google_Service_NetworkManagement_StorageBucketInfo');
