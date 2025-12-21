<?php


namespace Google\Service\Baremetalsolution;

class InstanceConfig extends \Google\Collection
{
  
  public const NETWORK_CONFIG_NETWORKCONFIG_UNSPECIFIED = 'NETWORKCONFIG_UNSPECIFIED';
  
  public const NETWORK_CONFIG_SINGLE_VLAN = 'SINGLE_VLAN';
  
  public const NETWORK_CONFIG_MULTI_VLAN = 'MULTI_VLAN';
  protected $collection_key = 'sshKeyNames';
  
  public $accountNetworksEnabled;
  protected $clientNetworkType = NetworkAddress::class;
  protected $clientNetworkDataType = '';
  
  public $hyperthreading;
  
  public $id;
  
  public $instanceType;
  
  public $kmsKeyVersion;
  protected $logicalInterfacesType = GoogleCloudBaremetalsolutionV2LogicalInterface::class;
  protected $logicalInterfacesDataType = 'array';
  
  public $name;
  
  public $networkConfig;
  
  public $networkTemplate;
  
  public $osImage;
  protected $privateNetworkType = NetworkAddress::class;
  protected $privateNetworkDataType = '';
  
  public $sshKeyNames;
  
  public $userNote;

  
  public function setAccountNetworksEnabled($accountNetworksEnabled)
  {
    $this->accountNetworksEnabled = $accountNetworksEnabled;
  }
  
  public function getAccountNetworksEnabled()
  {
    return $this->accountNetworksEnabled;
  }
  
  public function setClientNetwork(NetworkAddress $clientNetwork)
  {
    $this->clientNetwork = $clientNetwork;
  }
  
  public function getClientNetwork()
  {
    return $this->clientNetwork;
  }
  
  public function setHyperthreading($hyperthreading)
  {
    $this->hyperthreading = $hyperthreading;
  }
  
  public function getHyperthreading()
  {
    return $this->hyperthreading;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  
  public function setLogicalInterfaces($logicalInterfaces)
  {
    $this->logicalInterfaces = $logicalInterfaces;
  }
  
  public function getLogicalInterfaces()
  {
    return $this->logicalInterfaces;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkConfig($networkConfig)
  {
    $this->networkConfig = $networkConfig;
  }
  
  public function getNetworkConfig()
  {
    return $this->networkConfig;
  }
  
  public function setNetworkTemplate($networkTemplate)
  {
    $this->networkTemplate = $networkTemplate;
  }
  
  public function getNetworkTemplate()
  {
    return $this->networkTemplate;
  }
  
  public function setOsImage($osImage)
  {
    $this->osImage = $osImage;
  }
  
  public function getOsImage()
  {
    return $this->osImage;
  }
  
  public function setPrivateNetwork(NetworkAddress $privateNetwork)
  {
    $this->privateNetwork = $privateNetwork;
  }
  
  public function getPrivateNetwork()
  {
    return $this->privateNetwork;
  }
  
  public function setSshKeyNames($sshKeyNames)
  {
    $this->sshKeyNames = $sshKeyNames;
  }
  
  public function getSshKeyNames()
  {
    return $this->sshKeyNames;
  }
  
  public function setUserNote($userNote)
  {
    $this->userNote = $userNote;
  }
  
  public function getUserNote()
  {
    return $this->userNote;
  }
}


class_alias(InstanceConfig::class, 'Google_Service_Baremetalsolution_InstanceConfig');
