<?php


namespace Google\Service\NetAppFiles;

class CacheConfig extends \Google\Model
{
  
  public const CACHE_PRE_POPULATE_STATE_CACHE_PRE_POPULATE_STATE_UNSPECIFIED = 'CACHE_PRE_POPULATE_STATE_UNSPECIFIED';
  
  public const CACHE_PRE_POPULATE_STATE_NOT_NEEDED = 'NOT_NEEDED';
  
  public const CACHE_PRE_POPULATE_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const CACHE_PRE_POPULATE_STATE_COMPLETE = 'COMPLETE';
  
  public const CACHE_PRE_POPULATE_STATE_ERROR = 'ERROR';
  protected $cachePrePopulateType = CachePrePopulate::class;
  protected $cachePrePopulateDataType = '';
  
  public $cachePrePopulateState;
  
  public $cifsChangeNotifyEnabled;
  
  public $writebackEnabled;

  
  public function setCachePrePopulate(CachePrePopulate $cachePrePopulate)
  {
    $this->cachePrePopulate = $cachePrePopulate;
  }
  
  public function getCachePrePopulate()
  {
    return $this->cachePrePopulate;
  }
  
  public function setCachePrePopulateState($cachePrePopulateState)
  {
    $this->cachePrePopulateState = $cachePrePopulateState;
  }
  
  public function getCachePrePopulateState()
  {
    return $this->cachePrePopulateState;
  }
  
  public function setCifsChangeNotifyEnabled($cifsChangeNotifyEnabled)
  {
    $this->cifsChangeNotifyEnabled = $cifsChangeNotifyEnabled;
  }
  
  public function getCifsChangeNotifyEnabled()
  {
    return $this->cifsChangeNotifyEnabled;
  }
  
  public function setWritebackEnabled($writebackEnabled)
  {
    $this->writebackEnabled = $writebackEnabled;
  }
  
  public function getWritebackEnabled()
  {
    return $this->writebackEnabled;
  }
}


class_alias(CacheConfig::class, 'Google_Service_NetAppFiles_CacheConfig');
