<?php


namespace Google\Service\CloudComposer;

class NodeConfig extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $composerInternalIpv4CidrBlock;
  
  public $composerNetworkAttachment;
  
  public $diskSizeGb;
  
  public $enableIpMasqAgent;
  protected $ipAllocationPolicyType = IPAllocationPolicy::class;
  protected $ipAllocationPolicyDataType = '';
  
  public $location;
  
  public $machineType;
  
  public $network;
  
  public $oauthScopes;
  
  public $serviceAccount;
  
  public $subnetwork;
  
  public $tags;

  
  public function setComposerInternalIpv4CidrBlock($composerInternalIpv4CidrBlock)
  {
    $this->composerInternalIpv4CidrBlock = $composerInternalIpv4CidrBlock;
  }
  
  public function getComposerInternalIpv4CidrBlock()
  {
    return $this->composerInternalIpv4CidrBlock;
  }
  
  public function setComposerNetworkAttachment($composerNetworkAttachment)
  {
    $this->composerNetworkAttachment = $composerNetworkAttachment;
  }
  
  public function getComposerNetworkAttachment()
  {
    return $this->composerNetworkAttachment;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setEnableIpMasqAgent($enableIpMasqAgent)
  {
    $this->enableIpMasqAgent = $enableIpMasqAgent;
  }
  
  public function getEnableIpMasqAgent()
  {
    return $this->enableIpMasqAgent;
  }
  
  public function setIpAllocationPolicy(IPAllocationPolicy $ipAllocationPolicy)
  {
    $this->ipAllocationPolicy = $ipAllocationPolicy;
  }
  
  public function getIpAllocationPolicy()
  {
    return $this->ipAllocationPolicy;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setOauthScopes($oauthScopes)
  {
    $this->oauthScopes = $oauthScopes;
  }
  
  public function getOauthScopes()
  {
    return $this->oauthScopes;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(NodeConfig::class, 'Google_Service_CloudComposer_NodeConfig');
