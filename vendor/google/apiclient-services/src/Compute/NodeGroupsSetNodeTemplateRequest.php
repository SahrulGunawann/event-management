<?php


namespace Google\Service\Compute;

class NodeGroupsSetNodeTemplateRequest extends \Google\Model
{
  
  public $nodeTemplate;

  
  public function setNodeTemplate($nodeTemplate)
  {
    $this->nodeTemplate = $nodeTemplate;
  }
  
  public function getNodeTemplate()
  {
    return $this->nodeTemplate;
  }
}


class_alias(NodeGroupsSetNodeTemplateRequest::class, 'Google_Service_Compute_NodeGroupsSetNodeTemplateRequest');
