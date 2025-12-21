<?php


namespace Google\Service\Compute;

class NodeGroupsAddNodesRequest extends \Google\Model
{
  
  public $additionalNodeCount;

  
  public function setAdditionalNodeCount($additionalNodeCount)
  {
    $this->additionalNodeCount = $additionalNodeCount;
  }
  
  public function getAdditionalNodeCount()
  {
    return $this->additionalNodeCount;
  }
}


class_alias(NodeGroupsAddNodesRequest::class, 'Google_Service_Compute_NodeGroupsAddNodesRequest');
