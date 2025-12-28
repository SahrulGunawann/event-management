<?php


namespace Google\Service\Compute;

class UrlMapTestHeader extends \Google\Model
{
  
  public $name;
  
  public $value;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(UrlMapTestHeader::class, 'Google_Service_Compute_UrlMapTestHeader');
