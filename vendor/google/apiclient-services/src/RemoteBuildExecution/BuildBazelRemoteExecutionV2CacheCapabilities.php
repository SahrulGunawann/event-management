<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2CacheCapabilities extends \Google\Collection
{
  protected $collection_key = 'supportedCompressor';
  protected $actionCacheUpdateCapabilitiesType = BuildBazelRemoteExecutionV2ActionCacheUpdateCapabilities::class;
  protected $actionCacheUpdateCapabilitiesDataType = '';
  protected $cachePriorityCapabilitiesType = BuildBazelRemoteExecutionV2PriorityCapabilities::class;
  protected $cachePriorityCapabilitiesDataType = '';
  public $digestFunction;
  public $maxBatchTotalSizeBytes;
  public $supportedCompressor;
  public $symlinkAbsolutePathStrategy;

  
  public function setActionCacheUpdateCapabilities(BuildBazelRemoteExecutionV2ActionCacheUpdateCapabilities $actionCacheUpdateCapabilities)
  {
    $this->actionCacheUpdateCapabilities = $actionCacheUpdateCapabilities;
  }
  
  public function getActionCacheUpdateCapabilities()
  {
    return $this->actionCacheUpdateCapabilities;
  }
  
  public function setCachePriorityCapabilities(BuildBazelRemoteExecutionV2PriorityCapabilities $cachePriorityCapabilities)
  {
    $this->cachePriorityCapabilities = $cachePriorityCapabilities;
  }
  
  public function getCachePriorityCapabilities()
  {
    return $this->cachePriorityCapabilities;
  }
  public function setDigestFunction($digestFunction)
  {
    $this->digestFunction = $digestFunction;
  }
  public function getDigestFunction()
  {
    return $this->digestFunction;
  }
  public function setMaxBatchTotalSizeBytes($maxBatchTotalSizeBytes)
  {
    $this->maxBatchTotalSizeBytes = $maxBatchTotalSizeBytes;
  }
  public function getMaxBatchTotalSizeBytes()
  {
    return $this->maxBatchTotalSizeBytes;
  }
  public function setSupportedCompressor($supportedCompressor)
  {
    $this->supportedCompressor = $supportedCompressor;
  }
  public function getSupportedCompressor()
  {
    return $this->supportedCompressor;
  }
  public function setSymlinkAbsolutePathStrategy($symlinkAbsolutePathStrategy)
  {
    $this->symlinkAbsolutePathStrategy = $symlinkAbsolutePathStrategy;
  }
  public function getSymlinkAbsolutePathStrategy()
  {
    return $this->symlinkAbsolutePathStrategy;
  }
}


class_alias(BuildBazelRemoteExecutionV2CacheCapabilities::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2CacheCapabilities');
