<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AwsAccountRegex extends \Google\Model
{
  
  public $accountIdRegex;

  
  public function setAccountIdRegex($accountIdRegex)
  {
    $this->accountIdRegex = $accountIdRegex;
  }
  
  public function getAccountIdRegex()
  {
    return $this->accountIdRegex;
  }
}


class_alias(GooglePrivacyDlpV2AwsAccountRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2AwsAccountRegex');
