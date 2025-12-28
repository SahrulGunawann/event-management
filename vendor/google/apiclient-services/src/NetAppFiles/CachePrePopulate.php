<?php


namespace Google\Service\NetAppFiles;

class CachePrePopulate extends \Google\Collection
{
  protected $collection_key = 'pathList';
  
  public $excludePathList;
  
  public $pathList;
  
  public $recursion;

  
  public function setExcludePathList($excludePathList)
  {
    $this->excludePathList = $excludePathList;
  }
  
  public function getExcludePathList()
  {
    return $this->excludePathList;
  }
  
  public function setPathList($pathList)
  {
    $this->pathList = $pathList;
  }
  
  public function getPathList()
  {
    return $this->pathList;
  }
  
  public function setRecursion($recursion)
  {
    $this->recursion = $recursion;
  }
  
  public function getRecursion()
  {
    return $this->recursion;
  }
}


class_alias(CachePrePopulate::class, 'Google_Service_NetAppFiles_CachePrePopulate');
