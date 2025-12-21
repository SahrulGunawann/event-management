<?php


namespace Google\Service\Container;

class NodeLabels extends \Google\Model
{
  
  public $labels;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(NodeLabels::class, 'Google_Service_Container_NodeLabels');
