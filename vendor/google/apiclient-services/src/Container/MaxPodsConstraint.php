<?php


namespace Google\Service\Container;

class MaxPodsConstraint extends \Google\Model
{
  
  public $maxPodsPerNode;

  
  public function setMaxPodsPerNode($maxPodsPerNode)
  {
    $this->maxPodsPerNode = $maxPodsPerNode;
  }
  
  public function getMaxPodsPerNode()
  {
    return $this->maxPodsPerNode;
  }
}


class_alias(MaxPodsConstraint::class, 'Google_Service_Container_MaxPodsConstraint');
