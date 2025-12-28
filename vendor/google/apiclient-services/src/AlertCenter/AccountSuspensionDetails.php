<?php


namespace Google\Service\AlertCenter;

class AccountSuspensionDetails extends \Google\Model
{
  
  public const ABUSE_REASON_ACCOUNT_SUSPENSION_ABUSE_REASON_UNSPECIFIED = 'ACCOUNT_SUSPENSION_ABUSE_REASON_UNSPECIFIED';
  
  public const ABUSE_REASON_TOS_VIOLATION = 'TOS_VIOLATION';
  
  public const ABUSE_REASON_SPAM = 'SPAM';
  
  public const ABUSE_REASON_PHISHING = 'PHISHING';
  
  public const ABUSE_REASON_TRAFFIC_PUMPING = 'TRAFFIC_PUMPING';
  
  public const ABUSE_REASON_FRAUD = 'FRAUD';
  
  public const ABUSE_REASON_NUMBER_HARVESTING = 'NUMBER_HARVESTING';
  
  public const ABUSE_REASON_PAYMENTS_FRAUD = 'PAYMENTS_FRAUD';
  
  public const ABUSE_REASON_UNWANTED_CONTENT = 'UNWANTED_CONTENT';
  
  public const ABUSE_REASON_UNQUALIFIED_EDU = 'UNQUALIFIED_EDU';
  
  public $abuseReason;
  
  public $productName;

  
  public function setAbuseReason($abuseReason)
  {
    $this->abuseReason = $abuseReason;
  }
  
  public function getAbuseReason()
  {
    return $this->abuseReason;
  }
  
  public function setProductName($productName)
  {
    $this->productName = $productName;
  }
  
  public function getProductName()
  {
    return $this->productName;
  }
}


class_alias(AccountSuspensionDetails::class, 'Google_Service_AlertCenter_AccountSuspensionDetails');
