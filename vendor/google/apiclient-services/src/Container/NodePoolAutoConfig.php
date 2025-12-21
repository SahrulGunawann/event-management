<?php


namespace Google\Service\Container;

class NodePoolAutoConfig extends \Google\Model
{
  protected $linuxNodeConfigType = LinuxNodeConfig::class;
  protected $linuxNodeConfigDataType = '';
  protected $networkTagsType = NetworkTags::class;
  protected $networkTagsDataType = '';
  protected $nodeKubeletConfigType = NodeKubeletConfig::class;
  protected $nodeKubeletConfigDataType = '';
  protected $resourceManagerTagsType = ResourceManagerTags::class;
  protected $resourceManagerTagsDataType = '';

  
  public function setLinuxNodeConfig(LinuxNodeConfig $linuxNodeConfig)
  {
    $this->linuxNodeConfig = $linuxNodeConfig;
  }
  
  public function getLinuxNodeConfig()
  {
    return $this->linuxNodeConfig;
  }
  
  public function setNetworkTags(NetworkTags $networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setNodeKubeletConfig(NodeKubeletConfig $nodeKubeletConfig)
  {
    $this->nodeKubeletConfig = $nodeKubeletConfig;
  }
  
  public function getNodeKubeletConfig()
  {
    return $this->nodeKubeletConfig;
  }
  
  public function setResourceManagerTags(ResourceManagerTags $resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
}


class_alias(NodePoolAutoConfig::class, 'Google_Service_Container_NodePoolAutoConfig');
