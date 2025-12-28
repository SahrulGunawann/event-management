<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ResourcePath extends \Google\Collection
{
  protected $collection_key = 'nodes';
  protected $nodesType = GoogleCloudSecuritycenterV2ResourcePathNode::class;
  protected $nodesDataType = 'array';

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(GoogleCloudSecuritycenterV2ResourcePath::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ResourcePath');
