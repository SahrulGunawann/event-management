<?php


namespace Google\Service\Testing;

class XcodeVersion extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $tags;
  
  public $version;

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(XcodeVersion::class, 'Google_Service_Testing_XcodeVersion');
