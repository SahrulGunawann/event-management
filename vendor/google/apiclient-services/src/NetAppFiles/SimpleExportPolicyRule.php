<?php


namespace Google\Service\NetAppFiles;

class SimpleExportPolicyRule extends \Google\Model
{
  
  public const ACCESS_TYPE_ACCESS_TYPE_UNSPECIFIED = 'ACCESS_TYPE_UNSPECIFIED';
  
  public const ACCESS_TYPE_READ_ONLY = 'READ_ONLY';
  
  public const ACCESS_TYPE_READ_WRITE = 'READ_WRITE';
  
  public const ACCESS_TYPE_READ_NONE = 'READ_NONE';
  
  public const SQUASH_MODE_SQUASH_MODE_UNSPECIFIED = 'SQUASH_MODE_UNSPECIFIED';
  
  public const SQUASH_MODE_NO_ROOT_SQUASH = 'NO_ROOT_SQUASH';
  
  public const SQUASH_MODE_ROOT_SQUASH = 'ROOT_SQUASH';
  
  public const SQUASH_MODE_ALL_SQUASH = 'ALL_SQUASH';
  
  public $accessType;
  
  public $allowedClients;
  
  public $anonUid;
  
  public $hasRootAccess;
  
  public $kerberos5ReadOnly;
  
  public $kerberos5ReadWrite;
  
  public $kerberos5iReadOnly;
  
  public $kerberos5iReadWrite;
  
  public $kerberos5pReadOnly;
  
  public $kerberos5pReadWrite;
  
  public $nfsv3;
  
  public $nfsv4;
  
  public $squashMode;

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setAllowedClients($allowedClients)
  {
    $this->allowedClients = $allowedClients;
  }
  
  public function getAllowedClients()
  {
    return $this->allowedClients;
  }
  
  public function setAnonUid($anonUid)
  {
    $this->anonUid = $anonUid;
  }
  
  public function getAnonUid()
  {
    return $this->anonUid;
  }
  
  public function setHasRootAccess($hasRootAccess)
  {
    $this->hasRootAccess = $hasRootAccess;
  }
  
  public function getHasRootAccess()
  {
    return $this->hasRootAccess;
  }
  
  public function setKerberos5ReadOnly($kerberos5ReadOnly)
  {
    $this->kerberos5ReadOnly = $kerberos5ReadOnly;
  }
  
  public function getKerberos5ReadOnly()
  {
    return $this->kerberos5ReadOnly;
  }
  
  public function setKerberos5ReadWrite($kerberos5ReadWrite)
  {
    $this->kerberos5ReadWrite = $kerberos5ReadWrite;
  }
  
  public function getKerberos5ReadWrite()
  {
    return $this->kerberos5ReadWrite;
  }
  
  public function setKerberos5iReadOnly($kerberos5iReadOnly)
  {
    $this->kerberos5iReadOnly = $kerberos5iReadOnly;
  }
  
  public function getKerberos5iReadOnly()
  {
    return $this->kerberos5iReadOnly;
  }
  
  public function setKerberos5iReadWrite($kerberos5iReadWrite)
  {
    $this->kerberos5iReadWrite = $kerberos5iReadWrite;
  }
  
  public function getKerberos5iReadWrite()
  {
    return $this->kerberos5iReadWrite;
  }
  
  public function setKerberos5pReadOnly($kerberos5pReadOnly)
  {
    $this->kerberos5pReadOnly = $kerberos5pReadOnly;
  }
  
  public function getKerberos5pReadOnly()
  {
    return $this->kerberos5pReadOnly;
  }
  
  public function setKerberos5pReadWrite($kerberos5pReadWrite)
  {
    $this->kerberos5pReadWrite = $kerberos5pReadWrite;
  }
  
  public function getKerberos5pReadWrite()
  {
    return $this->kerberos5pReadWrite;
  }
  
  public function setNfsv3($nfsv3)
  {
    $this->nfsv3 = $nfsv3;
  }
  
  public function getNfsv3()
  {
    return $this->nfsv3;
  }
  
  public function setNfsv4($nfsv4)
  {
    $this->nfsv4 = $nfsv4;
  }
  
  public function getNfsv4()
  {
    return $this->nfsv4;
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


class_alias(SimpleExportPolicyRule::class, 'Google_Service_NetAppFiles_SimpleExportPolicyRule');
