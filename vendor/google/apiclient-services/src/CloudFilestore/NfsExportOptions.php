<?php


namespace Google\Service\CloudFilestore;

class NfsExportOptions extends \Google\Collection
{
  
  public const ACCESS_MODE_ACCESS_MODE_UNSPECIFIED = 'ACCESS_MODE_UNSPECIFIED';
  
  public const ACCESS_MODE_READ_ONLY = 'READ_ONLY';
  
  public const ACCESS_MODE_READ_WRITE = 'READ_WRITE';
  
  public const SQUASH_MODE_SQUASH_MODE_UNSPECIFIED = 'SQUASH_MODE_UNSPECIFIED';
  
  public const SQUASH_MODE_NO_ROOT_SQUASH = 'NO_ROOT_SQUASH';
  
  public const SQUASH_MODE_ROOT_SQUASH = 'ROOT_SQUASH';
  protected $collection_key = 'ipRanges';
  
  public $accessMode;
  
  public $anonGid;
  
  public $anonUid;
  
  public $ipRanges;
  
  public $network;
  
  public $squashMode;

  
  public function setAccessMode($accessMode)
  {
    $this->accessMode = $accessMode;
  }
  
  public function getAccessMode()
  {
    return $this->accessMode;
  }
  
  public function setAnonGid($anonGid)
  {
    $this->anonGid = $anonGid;
  }
  
  public function getAnonGid()
  {
    return $this->anonGid;
  }
  
  public function setAnonUid($anonUid)
  {
    $this->anonUid = $anonUid;
  }
  
  public function getAnonUid()
  {
    return $this->anonUid;
  }
  
  public function setIpRanges($ipRanges)
  {
    $this->ipRanges = $ipRanges;
  }
  
  public function getIpRanges()
  {
    return $this->ipRanges;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setSquashMode($squashMode)
  {
    $this->squashMode = $squashMode;
  }
  
  public function getSquashMode()
  {
    return $this->squashMode;
  }
}


class_alias(NfsExportOptions::class, 'Google_Service_CloudFilestore_NfsExportOptions');
