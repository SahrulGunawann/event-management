<?php


namespace Google\Service\CloudSearch;

class Rank extends \Google\Model
{
  
  public $primary;
  
  public $secondary;

  
  public function setPrimary($primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setSecondary($secondary)
  {
    $this->secondary = $secondary;
  }
  
  public function getSecondary()
  {
    return $this->secondary;
  }
}


class_alias(Rank::class, 'Google_Service_CloudSearch_Rank');
