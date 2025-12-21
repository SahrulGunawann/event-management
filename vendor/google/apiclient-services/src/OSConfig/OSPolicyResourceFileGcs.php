<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceFileGcs extends \Google\Model
{
  
  public $bucket;
  
  public $generation;
  
  public $object;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setObject($object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
}


class_alias(OSPolicyResourceFileGcs::class, 'Google_Service_OSConfig_OSPolicyResourceFileGcs');
