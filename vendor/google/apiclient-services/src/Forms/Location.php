<?php


namespace Google\Service\Forms;

class Location extends \Google\Model
{
  
  public $index;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
}


class_alias(Location::class, 'Google_Service_Forms_Location');
