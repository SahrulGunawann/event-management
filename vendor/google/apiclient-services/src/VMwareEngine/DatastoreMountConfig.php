<?php


namespace Google\Service\VMwareEngine;

class DatastoreMountConfig extends \Google\Collection
{
  
  public const ACCESS_MODE_ACCESS_MODE_UNSPECIFIED = 'ACCESS_MODE_UNSPECIFIED';
  
  public const ACCESS_MODE_READ_ONLY = 'READ_ONLY';
  
  public const ACCESS_MODE_READ_WRITE = 'READ_WRITE';
  
  public const NFS_VERSION_NFS_VERSION_UNSPECIFIED = 'NFS_VERSION_UNSPECIFIED';
  
  public const NFS_VERSION_NFS_V3 = 'NFS_V3';
  
  public const SECURITY_TYPE_SECURITY_TYPE_UNSPECIFIED = 'SECURITY_TYPE_UNSPECIFIED';
  protected $collection_key = 'servers';
  
  public $accessMode;
  
  public $datastore;
  protected $datastoreNetworkType = DatastoreNetwork::class;
  protected $datastoreNetworkDataType = '';
  
  public $fileShare;
  
  public $nfsVersion;
  
  public $securityType;
  
  public $servers;

  
  public function setAccessMode($accessMode)
  {
    $this->accessMode = $accessMode;
  }
  
  public function getAccessMode()
  {
    return $this->accessMode;
  }
  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setDatastoreNetwork(DatastoreNetwork $datastoreNetwork)
  {
    $this->datastoreNetwork = $datastoreNetwork;
  }
  
  public function getDatastoreNetwork()
  {
    return $this->datastoreNetwork;
  }
  
  public function setFileShare($fileShare)
  {
    $this->fileShare = $fileShare;
  }
  
  public function getFileShare()
  {
    return $this->fileShare;
  }
  
  public function setNfsVersion($nfsVersion)
  {
    $this->nfsVersion = $nfsVersion;
  }
  
  public function getNfsVersion()
  {
    return $this->nfsVersion;
  }
  
  public function setSecurityType($securityType)
  {
    $this->securityType = $securityType;
  }
  
  public function getSecurityType()
  {
    return $this->securityType;
  }
  
  public function setServers($servers)
  {
    $this->servers = $servers;
  }
  
  public function getServers()
  {
    return $this->servers;
  }
}


class_alias(DatastoreMountConfig::class, 'Google_Service_VMwareEngine_DatastoreMountConfig');
