<?php


namespace Google\Service\Meet;

class ParticipantSession extends \Google\Model
{
  
  public $endTime;
  
  public $name;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ParticipantSession::class, 'Google_Service_Meet_ParticipantSession');
