<?php


namespace Google\Service\TrafficDirectorService;

class Pipe extends \Google\Model
{
  
  public $mode;
  
  public $path;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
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


class_alias(Pipe::class, 'Google_Service_TrafficDirectorService_Pipe');
