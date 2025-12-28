<?php


namespace Google\Service\SecureSourceManager;

class Position extends \Google\Model
{
  
  public $line;
  
  public $path;

  
  public function setLine($line)
  {
    $this->line = $line;
  }
  
  public function getLine()
  {
    return $this->line;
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


class_alias(Position::class, 'Google_Service_SecureSourceManager_Position');
