<?php


namespace Google\Service\SecurityCommandCenter;

class AttackPathEdge extends \Google\Model
{
  
  public $destination;
  
  public $source;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(AttackPathEdge::class, 'Google_Service_SecurityCommandCenter_AttackPathEdge');
