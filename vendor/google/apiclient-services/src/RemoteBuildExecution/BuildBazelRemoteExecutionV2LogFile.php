<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2LogFile extends \Google\Model
{
  protected $digestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $digestDataType = '';
  public $humanReadable;

  
  public function setDigest(BuildBazelRemoteExecutionV2Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  public function setHumanReadable($humanReadable)
  {
    $this->humanReadable = $humanReadable;
  }
  public function getHumanReadable()
  {
    return $this->humanReadable;
  }
}


class_alias(BuildBazelRemoteExecutionV2LogFile::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2LogFile');
