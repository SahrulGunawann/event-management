<?php


namespace Google\Service\Directory;

class Feature extends \Google\Model
{
  
  public $etags;
  
  public $kind;
  
  public $name;

  
  public function setEtags($etags)
  {
    $this->etags = $etags;
  }
  
  public function getEtags()
  {
    return $this->etags;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Feature::class, 'Google_Service_Directory_Feature');
