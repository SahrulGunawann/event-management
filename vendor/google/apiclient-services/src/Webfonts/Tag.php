<?php


namespace Google\Service\Webfonts;

class Tag extends \Google\Model
{
  
  public $name;
  
  public $weight;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(Tag::class, 'Google_Service_Webfonts_Tag');
