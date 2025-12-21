<?php


namespace Google\Service\Container;

class NodeTaints extends \Google\Collection
{
  protected $collection_key = 'taints';
  protected $taintsType = NodeTaint::class;
  protected $taintsDataType = 'array';

  
  public function setTaints($taints)
  {
    $this->taints = $taints;
  }
  
  public function getTaints()
  {
    return $this->taints;
  }
}


class_alias(NodeTaints::class, 'Google_Service_Container_NodeTaints');
