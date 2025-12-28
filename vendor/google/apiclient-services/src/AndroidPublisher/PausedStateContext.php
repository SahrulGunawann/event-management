<?php


namespace Google\Service\AndroidPublisher;

class PausedStateContext extends \Google\Model
{
  
  public $autoResumeTime;

  
  public function setAutoResumeTime($autoResumeTime)
  {
    $this->autoResumeTime = $autoResumeTime;
  }
  
  public function getAutoResumeTime()
  {
    return $this->autoResumeTime;
  }
}


class_alias(PausedStateContext::class, 'Google_Service_AndroidPublisher_PausedStateContext');
