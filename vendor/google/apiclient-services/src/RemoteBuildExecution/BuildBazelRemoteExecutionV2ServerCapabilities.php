<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ServerCapabilities extends \Google\Model
{
  protected $cacheCapabilitiesType = BuildBazelRemoteExecutionV2CacheCapabilities::class;
  protected $cacheCapabilitiesDataType = '';
  protected $deprecatedApiVersionType = BuildBazelSemverSemVer::class;
  protected $deprecatedApiVersionDataType = '';
  protected $executionCapabilitiesType = BuildBazelRemoteExecutionV2ExecutionCapabilities::class;
  protected $executionCapabilitiesDataType = '';
  protected $highApiVersionType = BuildBazelSemverSemVer::class;
  protected $highApiVersionDataType = '';
  protected $lowApiVersionType = BuildBazelSemverSemVer::class;
  protected $lowApiVersionDataType = '';

  
  public function setCacheCapabilities(BuildBazelRemoteExecutionV2CacheCapabilities $cacheCapabilities)
  {
    $this->cacheCapabilities = $cacheCapabilities;
  }
  
  public function getCacheCapabilities()
  {
    return $this->cacheCapabilities;
  }
  
  public function setDeprecatedApiVersion(BuildBazelSemverSemVer $deprecatedApiVersion)
  {
    $this->deprecatedApiVersion = $deprecatedApiVersion;
  }
  
  public function getDeprecatedApiVersion()
  {
    return $this->deprecatedApiVersion;
  }
  
  public function setExecutionCapabilities(BuildBazelRemoteExecutionV2ExecutionCapabilities $executionCapabilities)
  {
    $this->executionCapabilities = $executionCapabilities;
  }
  
  public function getExecutionCapabilities()
  {
    return $this->executionCapabilities;
  }
  
  public function setHighApiVersion(BuildBazelSemverSemVer $highApiVersion)
  {
    $this->highApiVersion = $highApiVersion;
  }
  
  public function getHighApiVersion()
  {
    return $this->highApiVersion;
  }
  
  public function setLowApiVersion(BuildBazelSemverSemVer $lowApiVersion)
  {
    $this->lowApiVersion = $lowApiVersion;
  }
  
  public function getLowApiVersion()
  {
    return $this->lowApiVersion;
  }
}


class_alias(BuildBazelRemoteExecutionV2ServerCapabilities::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ServerCapabilities');
