<?php


namespace Google\Service\Gmail;

class PopSettings extends \Google\Model
{
  
  public const ACCESS_WINDOW_accessWindowUnspecified = 'accessWindowUnspecified';
  
  public const ACCESS_WINDOW_disabled = 'disabled';
  
  public const ACCESS_WINDOW_fromNowOn = 'fromNowOn';
  
  public const ACCESS_WINDOW_allMail = 'allMail';
  
  public const DISPOSITION_dispositionUnspecified = 'dispositionUnspecified';
  
  public const DISPOSITION_leaveInInbox = 'leaveInInbox';
  
  public const DISPOSITION_archive = 'archive';
  
  public const DISPOSITION_trash = 'trash';
  
  public const DISPOSITION_markRead = 'markRead';
  
  public $accessWindow;
  
  public $disposition;

  
  public function setAccessWindow($accessWindow)
  {
    $this->accessWindow = $accessWindow;
  }
  
  public function getAccessWindow()
  {
    return $this->accessWindow;
  }
  
  public function setDisposition($disposition)
  {
    $this->disposition = $disposition;
  }
  
  public function getDisposition()
  {
    return $this->disposition;
  }
}


class_alias(PopSettings::class, 'Google_Service_Gmail_PopSettings');
