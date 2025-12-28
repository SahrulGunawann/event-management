<?php


namespace Google\Service\Testing;

class Orientation extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $id;
  
  public $name;
  
  public $tags;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(Orientation::class, 'Google_Service_Testing_Orientation');
