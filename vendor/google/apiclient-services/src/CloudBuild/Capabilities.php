<?php


namespace Google\Service\CloudBuild;

class Capabilities extends \Google\Collection
{
  protected $collection_key = 'drop';
  
  public $add;
  
  public $drop;

  
  public function setAdd($add)
  {
    $this->add = $add;
  }
  
  public function getAdd()
  {
    return $this->add;
  }
  
  public function setDrop($drop)
  {
    $this->drop = $drop;
  }
  
  public function getDrop()
  {
    return $this->drop;
  }
}


class_alias(Capabilities::class, 'Google_Service_CloudBuild_Capabilities');
