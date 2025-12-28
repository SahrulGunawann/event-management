<?php


namespace Google\Service\Storagetransfer;

class MetadataOptions extends \Google\Model
{
  
  public const ACL_ACL_UNSPECIFIED = 'ACL_UNSPECIFIED';
  
  public const ACL_ACL_DESTINATION_BUCKET_DEFAULT = 'ACL_DESTINATION_BUCKET_DEFAULT';
  
  public const ACL_ACL_PRESERVE = 'ACL_PRESERVE';
  
  public const GID_GID_UNSPECIFIED = 'GID_UNSPECIFIED';
  
  public const GID_GID_SKIP = 'GID_SKIP';
  
  public const GID_GID_NUMBER = 'GID_NUMBER';
  
  public const KMS_KEY_KMS_KEY_UNSPECIFIED = 'KMS_KEY_UNSPECIFIED';
  
  public const KMS_KEY_KMS_KEY_DESTINATION_BUCKET_DEFAULT = 'KMS_KEY_DESTINATION_BUCKET_DEFAULT';
  
  public const KMS_KEY_KMS_KEY_PRESERVE = 'KMS_KEY_PRESERVE';
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_MODE_SKIP = 'MODE_SKIP';
  
  public const MODE_MODE_PRESERVE = 'MODE_PRESERVE';
  
  public const STORAGE_CLASS_STORAGE_CLASS_UNSPECIFIED = 'STORAGE_CLASS_UNSPECIFIED';
  
  public const STORAGE_CLASS_STORAGE_CLASS_DESTINATION_BUCKET_DEFAULT = 'STORAGE_CLASS_DESTINATION_BUCKET_DEFAULT';
  
  public const STORAGE_CLASS_STORAGE_CLASS_PRESERVE = 'STORAGE_CLASS_PRESERVE';
  
  public const STORAGE_CLASS_STORAGE_CLASS_STANDARD = 'STORAGE_CLASS_STANDARD';
  
  public const STORAGE_CLASS_STORAGE_CLASS_NEARLINE = 'STORAGE_CLASS_NEARLINE';
  
  public const STORAGE_CLASS_STORAGE_CLASS_COLDLINE = 'STORAGE_CLASS_COLDLINE';
  
  public const STORAGE_CLASS_STORAGE_CLASS_ARCHIVE = 'STORAGE_CLASS_ARCHIVE';
  
  public const SYMLINK_SYMLINK_UNSPECIFIED = 'SYMLINK_UNSPECIFIED';
  
  public const SYMLINK_SYMLINK_SKIP = 'SYMLINK_SKIP';
  
  public const SYMLINK_SYMLINK_PRESERVE = 'SYMLINK_PRESERVE';
  
  public const TEMPORARY_HOLD_TEMPORARY_HOLD_UNSPECIFIED = 'TEMPORARY_HOLD_UNSPECIFIED';
  
  public const TEMPORARY_HOLD_TEMPORARY_HOLD_SKIP = 'TEMPORARY_HOLD_SKIP';
  
  public const TEMPORARY_HOLD_TEMPORARY_HOLD_PRESERVE = 'TEMPORARY_HOLD_PRESERVE';
  
  public const TIME_CREATED_TIME_CREATED_UNSPECIFIED = 'TIME_CREATED_UNSPECIFIED';
  
  public const TIME_CREATED_TIME_CREATED_SKIP = 'TIME_CREATED_SKIP';
  
  public const TIME_CREATED_TIME_CREATED_PRESERVE_AS_CUSTOM_TIME = 'TIME_CREATED_PRESERVE_AS_CUSTOM_TIME';
  
  public const UID_UID_UNSPECIFIED = 'UID_UNSPECIFIED';
  
  public const UID_UID_SKIP = 'UID_SKIP';
  
  public const UID_UID_NUMBER = 'UID_NUMBER';
  
  public $acl;
  
  public $gid;
  
  public $kmsKey;
  
  public $mode;
  
  public $storageClass;
  
  public $symlink;
  
  public $temporaryHold;
  
  public $timeCreated;
  
  public $uid;

  
  public function setAcl($acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setGid($gid)
  {
    $this->gid = $gid;
  }
  
  public function getGid()
  {
    return $this->gid;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
  
  public function setSymlink($symlink)
  {
    $this->symlink = $symlink;
  }
  
  public function getSymlink()
  {
    return $this->symlink;
  }
  
  public function setTemporaryHold($temporaryHold)
  {
    $this->temporaryHold = $temporaryHold;
  }
  
  public function getTemporaryHold()
  {
    return $this->temporaryHold;
  }
  
  public function setTimeCreated($timeCreated)
  {
    $this->timeCreated = $timeCreated;
  }
  
  public function getTimeCreated()
  {
    return $this->timeCreated;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(MetadataOptions::class, 'Google_Service_Storagetransfer_MetadataOptions');
