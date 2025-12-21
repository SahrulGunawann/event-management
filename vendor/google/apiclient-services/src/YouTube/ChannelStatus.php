<?php


namespace Google\Service\YouTube;

class ChannelStatus extends \Google\Model
{
  public const LONG_UPLOADS_STATUS_longUploadsUnspecified = 'longUploadsUnspecified';
  public const LONG_UPLOADS_STATUS_allowed = 'allowed';
  public const LONG_UPLOADS_STATUS_eligible = 'eligible';
  public const LONG_UPLOADS_STATUS_disallowed = 'disallowed';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  
  public $isChannelMonetizationEnabled;
  
  public $isLinked;
  
  public $longUploadsStatus;
  
  public $madeForKids;
  
  public $privacyStatus;
  
  public $selfDeclaredMadeForKids;

  
  public function setIsChannelMonetizationEnabled($isChannelMonetizationEnabled)
  {
    $this->isChannelMonetizationEnabled = $isChannelMonetizationEnabled;
  }
  
  public function getIsChannelMonetizationEnabled()
  {
    return $this->isChannelMonetizationEnabled;
  }
  
  public function setIsLinked($isLinked)
  {
    $this->isLinked = $isLinked;
  }
  
  public function getIsLinked()
  {
    return $this->isLinked;
  }
  
  public function setLongUploadsStatus($longUploadsStatus)
  {
    $this->longUploadsStatus = $longUploadsStatus;
  }
  
  public function getLongUploadsStatus()
  {
    return $this->longUploadsStatus;
  }
  
  public function setMadeForKids($madeForKids)
  {
    $this->madeForKids = $madeForKids;
  }
  
  public function getMadeForKids()
  {
    return $this->madeForKids;
  }
  
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
  
  public function setSelfDeclaredMadeForKids($selfDeclaredMadeForKids)
  {
    $this->selfDeclaredMadeForKids = $selfDeclaredMadeForKids;
  }
  
  public function getSelfDeclaredMadeForKids()
  {
    return $this->selfDeclaredMadeForKids;
  }
}


class_alias(ChannelStatus::class, 'Google_Service_YouTube_ChannelStatus');
