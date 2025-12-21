<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildbotResourceUsageStat extends \Google\Model
{
  public $total;
  public $used;

  public function setTotal($total)
  {
    $this->total = $total;
  }
  public function getTotal()
  {
    return $this->total;
  }
  public function setUsed($used)
  {
    $this->used = $used;
  }
  public function getUsed()
  {
    return $this->used;
  }
}


class_alias(GoogleDevtoolsRemotebuildbotResourceUsageStat::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildbotResourceUsageStat');
