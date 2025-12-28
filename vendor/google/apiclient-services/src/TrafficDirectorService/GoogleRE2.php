<?php


namespace Google\Service\TrafficDirectorService;

class GoogleRE2 extends \Google\Model
{
  
  public $maxProgramSize;

  
  public function setMaxProgramSize($maxProgramSize)
  {
    $this->maxProgramSize = $maxProgramSize;
  }
  
  public function getMaxProgramSize()
  {
    return $this->maxProgramSize;
  }
}


class_alias(GoogleRE2::class, 'Google_Service_TrafficDirectorService_GoogleRE2');
