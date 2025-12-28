<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildbotCommandEvents extends \Google\Model
{
  public $cmUsage;
  public $dockerCacheHit;
  public $dockerImageName;
  public $inputCacheMiss;
  public $numErrors;
  public $numWarnings;
  public $outputLocation;
  public $usedAsyncContainer;

  public function setCmUsage($cmUsage)
  {
    $this->cmUsage = $cmUsage;
  }
  public function getCmUsage()
  {
    return $this->cmUsage;
  }
  public function setDockerCacheHit($dockerCacheHit)
  {
    $this->dockerCacheHit = $dockerCacheHit;
  }
  public function getDockerCacheHit()
  {
    return $this->dockerCacheHit;
  }
  public function setDockerImageName($dockerImageName)
  {
    $this->dockerImageName = $dockerImageName;
  }
  public function getDockerImageName()
  {
    return $this->dockerImageName;
  }
  public function setInputCacheMiss($inputCacheMiss)
  {
    $this->inputCacheMiss = $inputCacheMiss;
  }
  public function getInputCacheMiss()
  {
    return $this->inputCacheMiss;
  }
  public function setNumErrors($numErrors)
  {
    $this->numErrors = $numErrors;
  }
  public function getNumErrors()
  {
    return $this->numErrors;
  }
  public function setNumWarnings($numWarnings)
  {
    $this->numWarnings = $numWarnings;
  }
  public function getNumWarnings()
  {
    return $this->numWarnings;
  }
  public function setOutputLocation($outputLocation)
  {
    $this->outputLocation = $outputLocation;
  }
  public function getOutputLocation()
  {
    return $this->outputLocation;
  }
  public function setUsedAsyncContainer($usedAsyncContainer)
  {
    $this->usedAsyncContainer = $usedAsyncContainer;
  }
  public function getUsedAsyncContainer()
  {
    return $this->usedAsyncContainer;
  }
}


class_alias(GoogleDevtoolsRemotebuildbotCommandEvents::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildbotCommandEvents');
