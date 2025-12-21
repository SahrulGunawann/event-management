<?php


namespace Google\Service\Container;

class ServerConfig extends \Google\Collection
{
  protected $collection_key = 'validNodeVersions';
  protected $channelsType = ReleaseChannelConfig::class;
  protected $channelsDataType = 'array';
  
  public $defaultClusterVersion;
  
  public $defaultImageType;
  
  public $validImageTypes;
  
  public $validMasterVersions;
  
  public $validNodeVersions;

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
  
  public function setDefaultClusterVersion($defaultClusterVersion)
  {
    $this->defaultClusterVersion = $defaultClusterVersion;
  }
  
  public function getDefaultClusterVersion()
  {
    return $this->defaultClusterVersion;
  }
  
  public function setDefaultImageType($defaultImageType)
  {
    $this->defaultImageType = $defaultImageType;
  }
  
  public function getDefaultImageType()
  {
    return $this->defaultImageType;
  }
  
  public function setValidImageTypes($validImageTypes)
  {
    $this->validImageTypes = $validImageTypes;
  }
  
  public function getValidImageTypes()
  {
    return $this->validImageTypes;
  }
  
  public function setValidMasterVersions($validMasterVersions)
  {
    $this->validMasterVersions = $validMasterVersions;
  }
  
  public function getValidMasterVersions()
  {
    return $this->validMasterVersions;
  }
  
  public function setValidNodeVersions($validNodeVersions)
  {
    $this->validNodeVersions = $validNodeVersions;
  }
  
  public function getValidNodeVersions()
  {
    return $this->validNodeVersions;
  }
}


class_alias(ServerConfig::class, 'Google_Service_Container_ServerConfig');
