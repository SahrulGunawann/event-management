<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2Action extends \Google\Model
{
  protected $commandDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $commandDigestDataType = '';
  public $doNotCache;
  protected $inputRootDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $inputRootDigestDataType = '';
  protected $platformType = BuildBazelRemoteExecutionV2Platform::class;
  protected $platformDataType = '';
  public $salt;
  public $timeout;

  
  public function setCommandDigest(BuildBazelRemoteExecutionV2Digest $commandDigest)
  {
    $this->commandDigest = $commandDigest;
  }
  
  public function getCommandDigest()
  {
    return $this->commandDigest;
  }
  public function setDoNotCache($doNotCache)
  {
    $this->doNotCache = $doNotCache;
  }
  public function getDoNotCache()
  {
    return $this->doNotCache;
  }
  
  public function setInputRootDigest(BuildBazelRemoteExecutionV2Digest $inputRootDigest)
  {
    $this->inputRootDigest = $inputRootDigest;
  }
  
  public function getInputRootDigest()
  {
    return $this->inputRootDigest;
  }
  
  public function setPlatform(BuildBazelRemoteExecutionV2Platform $platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  public function setSalt($salt)
  {
    $this->salt = $salt;
  }
  public function getSalt()
  {
    return $this->salt;
  }
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(BuildBazelRemoteExecutionV2Action::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2Action');
