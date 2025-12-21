<?php


namespace Google\Service\PlayIntegrity;

class AccountDetails extends \Google\Model
{
  
  public const APP_LICENSING_VERDICT_UNKNOWN = 'UNKNOWN';
  
  public const APP_LICENSING_VERDICT_LICENSED = 'LICENSED';
  
  public const APP_LICENSING_VERDICT_UNLICENSED = 'UNLICENSED';
  
  public const APP_LICENSING_VERDICT_UNEVALUATED = 'UNEVALUATED';
  protected $accountActivityType = AccountActivity::class;
  protected $accountActivityDataType = '';
  
  public $appLicensingVerdict;

  
  public function setAccountActivity(AccountActivity $accountActivity)
  {
    $this->accountActivity = $accountActivity;
  }
  
  public function getAccountActivity()
  {
    return $this->accountActivity;
  }
  
  public function setAppLicensingVerdict($appLicensingVerdict)
  {
    $this->appLicensingVerdict = $appLicensingVerdict;
  }
  
  public function getAppLicensingVerdict()
  {
    return $this->appLicensingVerdict;
  }
}


class_alias(AccountDetails::class, 'Google_Service_PlayIntegrity_AccountDetails');
