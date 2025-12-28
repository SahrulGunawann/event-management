<?php


namespace Google\Service\CloudDeploy;

class TimedPromoteReleaseOperation extends \Google\Model
{
  
  public $phase;
  
  public $release;
  
  public $targetId;

  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
  
  public function setRelease($release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
}


class_alias(TimedPromoteReleaseOperation::class, 'Google_Service_CloudDeploy_TimedPromoteReleaseOperation');
