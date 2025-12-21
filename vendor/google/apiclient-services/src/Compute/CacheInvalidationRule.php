<?php


namespace Google\Service\Compute;

class CacheInvalidationRule extends \Google\Collection
{
  protected $collection_key = 'cacheTags';
  
  public $cacheTags;
  
  public $host;
  
  public $path;

  
  public function setCacheTags($cacheTags)
  {
    $this->cacheTags = $cacheTags;
  }
  
  public function getCacheTags()
  {
    return $this->cacheTags;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(CacheInvalidationRule::class, 'Google_Service_Compute_CacheInvalidationRule');
