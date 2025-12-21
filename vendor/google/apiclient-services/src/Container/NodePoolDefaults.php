<?php


namespace Google\Service\Container;

class NodePoolDefaults extends \Google\Model
{
  protected $nodeConfigDefaultsType = NodeConfigDefaults::class;
  protected $nodeConfigDefaultsDataType = '';

  
  public function setNodeConfigDefaults(NodeConfigDefaults $nodeConfigDefaults)
  {
    $this->nodeConfigDefaults = $nodeConfigDefaults;
  }
  
  public function getNodeConfigDefaults()
  {
    return $this->nodeConfigDefaults;
  }
}


class_alias(NodePoolDefaults::class, 'Google_Service_Container_NodePoolDefaults');
