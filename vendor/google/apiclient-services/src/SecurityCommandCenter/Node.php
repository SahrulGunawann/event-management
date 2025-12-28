<?php


namespace Google\Service\SecurityCommandCenter;

class Node extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Node::class, 'Google_Service_SecurityCommandCenter_Node');
