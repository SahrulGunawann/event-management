<?php


namespace Google\Service\Gmail;

class SendAs extends \Google\Model
{
  
  public const VERIFICATION_STATUS_verificationStatusUnspecified = 'verificationStatusUnspecified';
  
  public const VERIFICATION_STATUS_accepted = 'accepted';
  
  public const VERIFICATION_STATUS_pending = 'pending';
  
  public $displayName;
  
  public $isDefault;
  
  public $isPrimary;
  
  public $replyToAddress;
  
  public $sendAsEmail;
  
  public $signature;
  protected $smtpMsaType = SmtpMsa::class;
  protected $smtpMsaDataType = '';
  
  public $treatAsAlias;
  
  public $verificationStatus;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setIsPrimary($isPrimary)
  {
    $this->isPrimary = $isPrimary;
  }
  
  public function getIsPrimary()
  {
    return $this->isPrimary;
  }
  
  public function setReplyToAddress($replyToAddress)
  {
    $this->replyToAddress = $replyToAddress;
  }
  
  public function getReplyToAddress()
  {
    return $this->replyToAddress;
  }
  
  public function setSendAsEmail($sendAsEmail)
  {
    $this->sendAsEmail = $sendAsEmail;
  }
  
  public function getSendAsEmail()
  {
    return $this->sendAsEmail;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
  
  public function setSmtpMsa(SmtpMsa $smtpMsa)
  {
    $this->smtpMsa = $smtpMsa;
  }
  
  public function getSmtpMsa()
  {
    return $this->smtpMsa;
  }
  
  public function setTreatAsAlias($treatAsAlias)
  {
    $this->treatAsAlias = $treatAsAlias;
  }
  
  public function getTreatAsAlias()
  {
    return $this->treatAsAlias;
  }
  
  public function setVerificationStatus($verificationStatus)
  {
    $this->verificationStatus = $verificationStatus;
  }
  
  public function getVerificationStatus()
  {
    return $this->verificationStatus;
  }
}


class_alias(SendAs::class, 'Google_Service_Gmail_SendAs');
