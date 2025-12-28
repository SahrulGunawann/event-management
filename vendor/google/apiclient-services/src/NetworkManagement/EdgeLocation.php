<?php


namespace Google\Service\NetworkManagement;

class EdgeLocation extends \Google\Model
{
  
  public $metropolitanArea;

  
  public function setMetropolitanArea($metropolitanArea)
  {
    $this->metropolitanArea = $metropolitanArea;
  }
  
  public function getMetropolitanArea()
  {
    return $this->metropolitanArea;
  }
}


class_alias(EdgeLocation::class, 'Google_Service_NetworkManagement_EdgeLocation');
