<?php


namespace Google\Service\ContainerAnalysis;

class NonCompliantFile extends \Google\Model
{
  
  public $displayCommand;
  
  public $path;
  
  public $reason;

  
  public function setDisplayCommand($displayCommand)
  {
    $this->displayCommand = $displayCommand;
  }
  
  public function getDisplayCommand()
  {
    return $this->displayCommand;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(NonCompliantFile::class, 'Google_Service_ContainerAnalysis_NonCompliantFile');
