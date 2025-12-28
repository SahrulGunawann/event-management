<?php


namespace Google\Service\Container;

class NetworkTags extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $tags;

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(NetworkTags::class, 'Google_Service_Container_NetworkTags');
