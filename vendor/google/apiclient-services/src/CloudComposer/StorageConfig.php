<?php


namespace Google\Service\CloudComposer;

class StorageConfig extends \Google\Model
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


class_alias(StorageConfig::class, 'Google_Service_CloudComposer_StorageConfig');
