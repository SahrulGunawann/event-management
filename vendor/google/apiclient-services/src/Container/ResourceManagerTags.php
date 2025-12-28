<?php


namespace Google\Service\Container;

class ResourceManagerTags extends \Google\Model
{
  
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


class_alias(ResourceManagerTags::class, 'Google_Service_Container_ResourceManagerTags');
