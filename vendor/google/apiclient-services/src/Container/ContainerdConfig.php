<?php


namespace Google\Service\Container;

class ContainerdConfig extends \Google\Collection
{
  protected $collection_key = 'registryHosts';
  protected $privateRegistryAccessConfigType = PrivateRegistryAccessConfig::class;
  protected $privateRegistryAccessConfigDataType = '';
  protected $registryHostsType = RegistryHostConfig::class;
  protected $registryHostsDataType = 'array';
  protected $writableCgroupsType = WritableCgroups::class;
  protected $writableCgroupsDataType = '';

  
  public function setPrivateRegistryAccessConfig(PrivateRegistryAccessConfig $privateRegistryAccessConfig)
  {
    $this->privateRegistryAccessConfig = $privateRegistryAccessConfig;
  }
  
  public function getPrivateRegistryAccessConfig()
  {
    return $this->privateRegistryAccessConfig;
  }
  
  public function setRegistryHosts($registryHosts)
  {
    $this->registryHosts = $registryHosts;
  }
  
  public function getRegistryHosts()
  {
    return $this->registryHosts;
  }
  
  public function setWritableCgroups(WritableCgroups $writableCgroups)
  {
    $this->writableCgroups = $writableCgroups;
  }
  
  public function getWritableCgroups()
  {
    return $this->writableCgroups;
  }
}


class_alias(ContainerdConfig::class, 'Google_Service_Container_ContainerdConfig');
