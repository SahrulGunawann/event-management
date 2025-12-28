<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2Digest extends \Google\Model
{
  public $hash;
  public $sizeBytes;

  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  public function getHash()
  {
    return $this->hash;
  }
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2Digest::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2Digest');
