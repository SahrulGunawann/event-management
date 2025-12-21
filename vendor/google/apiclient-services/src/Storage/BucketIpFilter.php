<?php


namespace Google\Service\Storage;

class BucketIpFilter extends \Google\Collection
{
  protected $collection_key = 'vpcNetworkSources';
  
  public $allowAllServiceAgentAccess;
  
  public $allowCrossOrgVpcs;
  
  public $mode;
  protected $publicNetworkSourceType = BucketIpFilterPublicNetworkSource::class;
  protected $publicNetworkSourceDataType = '';
  protected $vpcNetworkSourcesType = BucketIpFilterVpcNetworkSources::class;
  protected $vpcNetworkSourcesDataType = 'array';

  
  public function setAllowAllServiceAgentAccess($allowAllServiceAgentAccess)
  {
    $this->allowAllServiceAgentAccess = $allowAllServiceAgentAccess;
  }
  
  public function getAllowAllServiceAgentAccess()
  {
    return $this->allowAllServiceAgentAccess;
  }
  
  public function setAllowCrossOrgVpcs($allowCrossOrgVpcs)
  {
    $this->allowCrossOrgVpcs = $allowCrossOrgVpcs;
  }
  
  public function getAllowCrossOrgVpcs()
  {
    return $this->allowCrossOrgVpcs;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setPublicNetworkSource(BucketIpFilterPublicNetworkSource $publicNetworkSource)
  {
    $this->publicNetworkSource = $publicNetworkSource;
  }
  
  public function getPublicNetworkSource()
  {
    return $this->publicNetworkSource;
  }
  
  public function setVpcNetworkSources($vpcNetworkSources)
  {
    $this->vpcNetworkSources = $vpcNetworkSources;
  }
  
  public function getVpcNetworkSources()
  {
    return $this->vpcNetworkSources;
  }
}


class_alias(BucketIpFilter::class, 'Google_Service_Storage_BucketIpFilter');
