<?php


namespace Google\Service\CloudSearch;

class Toolbar extends \Google\Model
{
  
  public $color;
  
  public $iconUrl;
  
  public $name;

  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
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


class_alias(Toolbar::class, 'Google_Service_CloudSearch_Toolbar');
