<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandOverhead extends \Google\Model
{
  public $duration;
  public $overhead;

  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  public function getDuration()
  {
    return $this->duration;
  }
  public function setOverhead($overhead)
  {
    $this->overhead = $overhead;
  }
  public function getOverhead()
  {
    return $this->overhead;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandOverhead::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandOverhead');
