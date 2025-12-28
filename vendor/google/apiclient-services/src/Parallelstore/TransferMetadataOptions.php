<?php


namespace Google\Service\Parallelstore;

class TransferMetadataOptions extends \Google\Model
{
  
  public const GID_GID_UNSPECIFIED = 'GID_UNSPECIFIED';
  
  public const GID_GID_SKIP = 'GID_SKIP';
  
  public const GID_GID_NUMBER_PRESERVE = 'GID_NUMBER_PRESERVE';
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_MODE_SKIP = 'MODE_SKIP';
  
  public const MODE_MODE_PRESERVE = 'MODE_PRESERVE';
  
  public const UID_UID_UNSPECIFIED = 'UID_UNSPECIFIED';
  
  public const UID_UID_SKIP = 'UID_SKIP';
  
  public const UID_UID_NUMBER_PRESERVE = 'UID_NUMBER_PRESERVE';
  
  public $gid;
  
  public $mode;
  
  public $uid;

  
  public function setGid($gid)
  {
    $this->gid = $gid;
  }
  
  public function getGid()
  {
    return $this->gid;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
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


class_alias(TransferMetadataOptions::class, 'Google_Service_Parallelstore_TransferMetadataOptions');
