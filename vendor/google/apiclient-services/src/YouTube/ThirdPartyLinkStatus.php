<?php


namespace Google\Service\YouTube;

class ThirdPartyLinkStatus extends \Google\Model
{
  public const LINK_STATUS_unknown = 'unknown';
  public const LINK_STATUS_failed = 'failed';
  public const LINK_STATUS_pending = 'pending';
  public const LINK_STATUS_linked = 'linked';
  
  public $linkStatus;

  
  public function setLinkStatus($linkStatus)
  {
    $this->linkStatus = $linkStatus;
  }
  
  public function getLinkStatus()
  {
    return $this->linkStatus;
  }
}


class_alias(ThirdPartyLinkStatus::class, 'Google_Service_YouTube_ThirdPartyLinkStatus');
