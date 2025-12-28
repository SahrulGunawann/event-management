<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaAutoscale extends \Google\Model
{
  public $maxSize;
  public $minSize;

  public function setMaxSize($maxSize)
  {
    $this->maxSize = $maxSize;
  }
  public function getMaxSize()
  {
    return $this->maxSize;
  }
  public function setMinSize($minSize)
  {
    $this->minSize = $minSize;
  }
  public function getMinSize()
  {
    return $this->minSize;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaAutoscale::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaAutoscale');
