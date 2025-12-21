<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeviceGrant extends \Google\Collection
{
  public const CHANNEL_TYPE_CHANNEL_TYPE_UNSPECIFIED = 'CHANNEL_TYPE_UNSPECIFIED';
  public const CHANNEL_TYPE_CHANNEL_TYPE_GAA = 'CHANNEL_TYPE_GAA';
  public const CHANNEL_TYPE_CHANNEL_TYPE_PAL = 'CHANNEL_TYPE_PAL';
  public const STATE_GRANT_STATE_UNSPECIFIED = 'GRANT_STATE_UNSPECIFIED';
  
  public const STATE_GRANT_STATE_GRANTED = 'GRANT_STATE_GRANTED';
  
  public const STATE_GRANT_STATE_TERMINATED = 'GRANT_STATE_TERMINATED';
  
  public const STATE_GRANT_STATE_SUSPENDED = 'GRANT_STATE_SUSPENDED';
  
  public const STATE_GRANT_STATE_AUTHORIZED = 'GRANT_STATE_AUTHORIZED';
  
  public const STATE_GRANT_STATE_EXPIRED = 'GRANT_STATE_EXPIRED';
  protected $collection_key = 'suspensionReason';
  
  public $channelType;
  
  public $expireTime;
  protected $frequencyRangeType = SasPortalFrequencyRange::class;
  protected $frequencyRangeDataType = '';
  
  public $grantId;
  
  public $lastHeartbeatTransmitExpireTime;
  
  public $maxEirp;
  protected $moveListType = SasPortalDpaMoveList::class;
  protected $moveListDataType = 'array';
  
  public $state;
  
  public $suspensionReason;

  
  public function setChannelType($channelType)
  {
    $this->channelType = $channelType;
  }
  
  public function getChannelType()
  {
    return $this->channelType;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFrequencyRange(SasPortalFrequencyRange $frequencyRange)
  {
    $this->frequencyRange = $frequencyRange;
  }
  
  public function getFrequencyRange()
  {
    return $this->frequencyRange;
  }
  
  public function setGrantId($grantId)
  {
    $this->grantId = $grantId;
  }
  
  public function getGrantId()
  {
    return $this->grantId;
  }
  
  public function setLastHeartbeatTransmitExpireTime($lastHeartbeatTransmitExpireTime)
  {
    $this->lastHeartbeatTransmitExpireTime = $lastHeartbeatTransmitExpireTime;
  }
  
  public function getLastHeartbeatTransmitExpireTime()
  {
    return $this->lastHeartbeatTransmitExpireTime;
  }
  public function setMaxEirp($maxEirp)
  {
    $this->maxEirp = $maxEirp;
  }
  public function getMaxEirp()
  {
    return $this->maxEirp;
  }
  
  public function setMoveList($moveList)
  {
    $this->moveList = $moveList;
  }
  
  public function getMoveList()
  {
    return $this->moveList;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSuspensionReason($suspensionReason)
  {
    $this->suspensionReason = $suspensionReason;
  }
  
  public function getSuspensionReason()
  {
    return $this->suspensionReason;
  }
}


class_alias(SasPortalDeviceGrant::class, 'Google_Service_SASPortalTesting_SasPortalDeviceGrant');
