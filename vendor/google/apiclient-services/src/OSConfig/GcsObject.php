<?php


namespace Google\Service\OSConfig;

class GcsObject extends \Google\Model
{
  
  public $bucket;
  
  public $generationNumber;
  
  public $object;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setGenerationNumber($generationNumber)
  {
    $this->generationNumber = $generationNumber;
  }
  
  public function getGenerationNumber()
  {
    return $this->generationNumber;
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


class_alias(GcsObject::class, 'Google_Service_OSConfig_GcsObject');
