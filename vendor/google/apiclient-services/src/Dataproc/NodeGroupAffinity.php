<?php


namespace Google\Service\Dataproc;

class NodeGroupAffinity extends \Google\Model
{
  
  public $nodeGroupUri;

  
  public function setNodeGroupUri($nodeGroupUri)
  {
    $this->nodeGroupUri = $nodeGroupUri;
  }
  
  public function getNodeGroupUri()
  {
    return $this->nodeGroupUri;
  }
}


class_alias(NodeGroupAffinity::class, 'Google_Service_Dataproc_NodeGroupAffinity');
