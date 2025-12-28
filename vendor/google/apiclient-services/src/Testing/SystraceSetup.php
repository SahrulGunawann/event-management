<?php


namespace Google\Service\Testing;

class SystraceSetup extends \Google\Model
{
  
  public $durationSeconds;

  
  public function setDurationSeconds($durationSeconds)
  {
    $this->durationSeconds = $durationSeconds;
  }
  
  public function getDurationSeconds()
  {
    return $this->durationSeconds;
  }
}


class_alias(SystraceSetup::class, 'Google_Service_Testing_SystraceSetup');
