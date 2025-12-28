<?php


namespace Google\Service\CloudFilestore;

class FixedIOPS extends \Google\Model
{
  
  public $maxIops;

  
  public function setMaxIops($maxIops)
  {
    $this->maxIops = $maxIops;
  }
  
  public function getMaxIops()
  {
    return $this->maxIops;
  }
}


class_alias(FixedIOPS::class, 'Google_Service_CloudFilestore_FixedIOPS');
