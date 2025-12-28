<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildbotResourceUsageIOStats extends \Google\Model
{
  public $readBytesCount;
  public $readCount;
  public $readTimeMs;
  public $writeBytesCount;
  public $writeCount;
  public $writeTimeMs;

  public function setReadBytesCount($readBytesCount)
  {
    $this->readBytesCount = $readBytesCount;
  }
  public function getReadBytesCount()
  {
    return $this->readBytesCount;
  }
  public function setReadCount($readCount)
  {
    $this->readCount = $readCount;
  }
  public function getReadCount()
  {
    return $this->readCount;
  }
  public function setReadTimeMs($readTimeMs)
  {
    $this->readTimeMs = $readTimeMs;
  }
  public function getReadTimeMs()
  {
    return $this->readTimeMs;
  }
  public function setWriteBytesCount($writeBytesCount)
  {
    $this->writeBytesCount = $writeBytesCount;
  }
  public function getWriteBytesCount()
  {
    return $this->writeBytesCount;
  }
  public function setWriteCount($writeCount)
  {
    $this->writeCount = $writeCount;
  }
  public function getWriteCount()
  {
    return $this->writeCount;
  }
  public function setWriteTimeMs($writeTimeMs)
  {
    $this->writeTimeMs = $writeTimeMs;
  }
  public function getWriteTimeMs()
  {
    return $this->writeTimeMs;
  }
}


class_alias(GoogleDevtoolsRemotebuildbotResourceUsageIOStats::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildbotResourceUsageIOStats');
