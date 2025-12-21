<?php


namespace Google\Service\YouTube;

class Entity extends \Google\Model
{
  
  public $id;
  
  public $typeId;
  
  public $url;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setTypeId($typeId)
  {
    $this->typeId = $typeId;
  }
  
  public function getTypeId()
  {
    return $this->typeId;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Entity::class, 'Google_Service_YouTube_Entity');
