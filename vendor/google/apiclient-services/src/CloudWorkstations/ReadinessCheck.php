<?php


namespace Google\Service\CloudWorkstations;

class ReadinessCheck extends \Google\Model
{
  
  public $path;
  
  public $port;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(ReadinessCheck::class, 'Google_Service_CloudWorkstations_ReadinessCheck');
