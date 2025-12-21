<?php


namespace Google\Service\Datastream;

class GcsProfile extends \Google\Model
{
  
  public $bucket;
  
  public $rootPath;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setRootPath($rootPath)
  {
    $this->rootPath = $rootPath;
  }
  
  public function getRootPath()
  {
    return $this->rootPath;
  }
}


class_alias(GcsProfile::class, 'Google_Service_Datastream_GcsProfile');
