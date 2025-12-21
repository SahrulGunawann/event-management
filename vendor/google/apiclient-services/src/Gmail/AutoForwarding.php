<?php


namespace Google\Service\Gmail;

class AutoForwarding extends \Google\Model
{
  
  public const DISPOSITION_dispositionUnspecified = 'dispositionUnspecified';
  
  public const DISPOSITION_leaveInInbox = 'leaveInInbox';
  
  public const DISPOSITION_archive = 'archive';
  
  public const DISPOSITION_trash = 'trash';
  
  public const DISPOSITION_markRead = 'markRead';
  
  public $disposition;
  
  public $emailAddress;
  
  public $enabled;

  
  public function setDisposition($disposition)
  {
    $this->disposition = $disposition;
  }
  
  public function getDisposition()
  {
    return $this->disposition;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(AutoForwarding::class, 'Google_Service_Gmail_AutoForwarding');
