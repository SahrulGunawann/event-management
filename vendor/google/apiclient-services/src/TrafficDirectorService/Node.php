<?php


namespace Google\Service\TrafficDirectorService;

class Node extends \Google\Collection
{
  protected $collection_key = 'listeningAddresses';
  
  public $clientFeatures;
  
  public $cluster;
  protected $dynamicParametersType = ContextParams::class;
  protected $dynamicParametersDataType = 'map';
  protected $extensionsType = Extension::class;
  protected $extensionsDataType = 'array';
  
  public $id;
  protected $listeningAddressesType = Address::class;
  protected $listeningAddressesDataType = 'array';
  protected $localityType = Locality::class;
  protected $localityDataType = '';
  
  public $metadata;
  protected $userAgentBuildVersionType = BuildVersion::class;
  protected $userAgentBuildVersionDataType = '';
  
  public $userAgentName;
  
  public $userAgentVersion;

  
  public function setClientFeatures($clientFeatures)
  {
    $this->clientFeatures = $clientFeatures;
  }
  
  public function getClientFeatures()
  {
    return $this->clientFeatures;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setDynamicParameters($dynamicParameters)
  {
    $this->dynamicParameters = $dynamicParameters;
  }
  
  public function getDynamicParameters()
  {
    return $this->dynamicParameters;
  }
  
  public function setExtensions($extensions)
  {
    $this->extensions = $extensions;
  }
  
  public function getExtensions()
  {
    return $this->extensions;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setListeningAddresses($listeningAddresses)
  {
    $this->listeningAddresses = $listeningAddresses;
  }
  
  public function getListeningAddresses()
  {
    return $this->listeningAddresses;
  }
  
  public function setLocality(Locality $locality)
  {
    $this->locality = $locality;
  }
  
  public function getLocality()
  {
    return $this->locality;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setUserAgentBuildVersion(BuildVersion $userAgentBuildVersion)
  {
    $this->userAgentBuildVersion = $userAgentBuildVersion;
  }
  
  public function getUserAgentBuildVersion()
  {
    return $this->userAgentBuildVersion;
  }
  
  public function setUserAgentName($userAgentName)
  {
    $this->userAgentName = $userAgentName;
  }
  
  public function getUserAgentName()
  {
    return $this->userAgentName;
  }
  
  public function setUserAgentVersion($userAgentVersion)
  {
    $this->userAgentVersion = $userAgentVersion;
  }
  
  public function getUserAgentVersion()
  {
    return $this->userAgentVersion;
  }
}


class_alias(Node::class, 'Google_Service_TrafficDirectorService_Node');
