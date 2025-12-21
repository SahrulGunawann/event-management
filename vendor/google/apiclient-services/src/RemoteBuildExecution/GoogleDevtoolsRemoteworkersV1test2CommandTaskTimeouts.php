<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandTaskTimeouts extends \Google\Model
{
  public $execution;
  public $idle;
  public $shutdown;

  public function setExecution($execution)
  {
    $this->execution = $execution;
  }
  public function getExecution()
  {
    return $this->execution;
  }
  public function setIdle($idle)
  {
    $this->idle = $idle;
  }
  public function getIdle()
  {
    return $this->idle;
  }
  public function setShutdown($shutdown)
  {
    $this->shutdown = $shutdown;
  }
  public function getShutdown()
  {
    return $this->shutdown;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandTaskTimeouts::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandTaskTimeouts');
