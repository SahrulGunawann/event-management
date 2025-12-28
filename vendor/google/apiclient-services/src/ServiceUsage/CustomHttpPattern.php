<?php


namespace Google\Service\ServiceUsage;

class CustomHttpPattern extends \Google\Model
{
  
  public $kind;
  
  public $path;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(CustomHttpPattern::class, 'Google_Service_ServiceUsage_CustomHttpPattern');
