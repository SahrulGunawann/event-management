<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AwsAccount extends \Google\Model
{
  
  public $accountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
}


class_alias(GooglePrivacyDlpV2AwsAccount::class, 'Google_Service_DLP_GooglePrivacyDlpV2AwsAccount');
