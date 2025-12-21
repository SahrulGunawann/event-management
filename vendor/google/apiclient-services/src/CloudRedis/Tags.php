<?php


namespace Google\Service\CloudRedis;

class Tags extends \Google\Model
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


class_alias(Tags::class, 'Google_Service_CloudRedis_Tags');
