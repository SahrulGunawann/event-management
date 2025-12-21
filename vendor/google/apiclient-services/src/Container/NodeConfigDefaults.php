<?php


namespace Google\Service\Container;

class NodeConfigDefaults extends \Google\Model
{
  protected $containerdConfigType = ContainerdConfig::class;
  protected $containerdConfigDataType = '';
  protected $gcfsConfigType = GcfsConfig::class;
  protected $gcfsConfigDataType = '';
  protected $loggingConfigType = NodePoolLoggingConfig::class;
  protected $loggingConfigDataType = '';
  protected $nodeKubeletConfigType = NodeKubeletConfig::class;
  protected $nodeKubeletConfigDataType = '';

  
  public function setContainerdConfig(ContainerdConfig $containerdConfig)
  {
    $this->containerdConfig = $containerdConfig;
  }
  
  public function getContainerdConfig()
  {
    return $this->containerdConfig;
  }
  
  public function setGcfsConfig(GcfsConfig $gcfsConfig)
  {
    $this->gcfsConfig = $gcfsConfig;
  }
  
  public function getGcfsConfig()
  {
    return $this->gcfsConfig;
  }
  
  public function setLoggingConfig(NodePoolLoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setNodeKubeletConfig(NodeKubeletConfig $nodeKubeletConfig)
  {
    $this->nodeKubeletConfig = $nodeKubeletConfig;
  }
  
  public function getNodeKubeletConfig()
  {
    return $this->nodeKubeletConfig;
  }
}


class_alias(NodeConfigDefaults::class, 'Google_Service_Container_NodeConfigDefaults');
