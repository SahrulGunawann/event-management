<?php


namespace Google\Service\PlayIntegrity;

class EnvironmentDetails extends \Google\Model
{
  
  public const PLAY_PROTECT_VERDICT_PLAY_PROTECT_VERDICT_UNSPECIFIED = 'PLAY_PROTECT_VERDICT_UNSPECIFIED';
  
  public const PLAY_PROTECT_VERDICT_UNEVALUATED = 'UNEVALUATED';
  
  public const PLAY_PROTECT_VERDICT_NO_ISSUES = 'NO_ISSUES';
  
  public const PLAY_PROTECT_VERDICT_NO_DATA = 'NO_DATA';
  
  public const PLAY_PROTECT_VERDICT_MEDIUM_RISK = 'MEDIUM_RISK';
  
  public const PLAY_PROTECT_VERDICT_HIGH_RISK = 'HIGH_RISK';
  
  public const PLAY_PROTECT_VERDICT_POSSIBLE_RISK = 'POSSIBLE_RISK';
  protected $appAccessRiskVerdictType = AppAccessRiskVerdict::class;
  protected $appAccessRiskVerdictDataType = '';
  
  public $playProtectVerdict;

  
  public function setAppAccessRiskVerdict(AppAccessRiskVerdict $appAccessRiskVerdict)
  {
    $this->appAccessRiskVerdict = $appAccessRiskVerdict;
  }
  
  public function getAppAccessRiskVerdict()
  {
    return $this->appAccessRiskVerdict;
  }
  
  public function setPlayProtectVerdict($playProtectVerdict)
  {
    $this->playProtectVerdict = $playProtectVerdict;
  }
  
  public function getPlayProtectVerdict()
  {
    return $this->playProtectVerdict;
  }
}


class_alias(EnvironmentDetails::class, 'Google_Service_PlayIntegrity_EnvironmentDetails');
