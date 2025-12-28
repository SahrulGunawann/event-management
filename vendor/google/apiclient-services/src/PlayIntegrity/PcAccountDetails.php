<?php


namespace Google\Service\PlayIntegrity;

class PcAccountDetails extends \Google\Model
{
  
  public const APP_LICENSING_VERDICT_UNKNOWN = 'UNKNOWN';
  
  public const APP_LICENSING_VERDICT_LICENSED = 'LICENSED';
  
  public const APP_LICENSING_VERDICT_UNLICENSED = 'UNLICENSED';
  
  public const APP_LICENSING_VERDICT_UNEVALUATED = 'UNEVALUATED';
  
  public $appLicensingVerdict;

  
  public function setAppLicensingVerdict($appLicensingVerdict)
  {
    $this->appLicensingVerdict = $appLicensingVerdict;
  }
  
  public function getAppLicensingVerdict()
  {
    return $this->appLicensingVerdict;
  }
}


class_alias(PcAccountDetails::class, 'Google_Service_PlayIntegrity_PcAccountDetails');
