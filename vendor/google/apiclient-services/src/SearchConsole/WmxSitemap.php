<?php


namespace Google\Service\SearchConsole;

class WmxSitemap extends \Google\Collection
{
  public const TYPE_NOT_SITEMAP = 'NOT_SITEMAP';
  public const TYPE_URL_LIST = 'URL_LIST';
  public const TYPE_SITEMAP = 'SITEMAP';
  public const TYPE_RSS_FEED = 'RSS_FEED';
  public const TYPE_ATOM_FEED = 'ATOM_FEED';
  
  public const TYPE_PATTERN_SITEMAP = 'PATTERN_SITEMAP';
  
  public const TYPE_OCEANFRONT = 'OCEANFRONT';
  protected $collection_key = 'contents';
  protected $contentsType = WmxSitemapContent::class;
  protected $contentsDataType = 'array';
  
  public $errors;
  
  public $isPending;
  
  public $isSitemapsIndex;
  
  public $lastDownloaded;
  
  public $lastSubmitted;
  
  public $path;
  
  public $type;
  
  public $warnings;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setIsPending($isPending)
  {
    $this->isPending = $isPending;
  }
  
  public function getIsPending()
  {
    return $this->isPending;
  }
  
  public function setIsSitemapsIndex($isSitemapsIndex)
  {
    $this->isSitemapsIndex = $isSitemapsIndex;
  }
  
  public function getIsSitemapsIndex()
  {
    return $this->isSitemapsIndex;
  }
  
  public function setLastDownloaded($lastDownloaded)
  {
    $this->lastDownloaded = $lastDownloaded;
  }
  
  public function getLastDownloaded()
  {
    return $this->lastDownloaded;
  }
  
  public function setLastSubmitted($lastSubmitted)
  {
    $this->lastSubmitted = $lastSubmitted;
  }
  
  public function getLastSubmitted()
  {
    return $this->lastSubmitted;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(WmxSitemap::class, 'Google_Service_SearchConsole_WmxSitemap');
