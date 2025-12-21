<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1AccessStateDiff extends \Google\Model
{
  
  public const ACCESS_CHANGE_ACCESS_CHANGE_TYPE_UNSPECIFIED = 'ACCESS_CHANGE_TYPE_UNSPECIFIED';
  
  public const ACCESS_CHANGE_NO_CHANGE = 'NO_CHANGE';
  
  public const ACCESS_CHANGE_UNKNOWN_CHANGE = 'UNKNOWN_CHANGE';
  
  public const ACCESS_CHANGE_ACCESS_REVOKED = 'ACCESS_REVOKED';
  
  public const ACCESS_CHANGE_ACCESS_GAINED = 'ACCESS_GAINED';
  
  public const ACCESS_CHANGE_ACCESS_MAYBE_REVOKED = 'ACCESS_MAYBE_REVOKED';
  
  public const ACCESS_CHANGE_ACCESS_MAYBE_GAINED = 'ACCESS_MAYBE_GAINED';
  
  public $accessChange;
  protected $baselineType = GoogleCloudPolicysimulatorV1ExplainedAccess::class;
  protected $baselineDataType = '';
  protected $simulatedType = GoogleCloudPolicysimulatorV1ExplainedAccess::class;
  protected $simulatedDataType = '';

  
  public function setAccessChange($accessChange)
  {
    $this->accessChange = $accessChange;
  }
  
  public function getAccessChange()
  {
    return $this->accessChange;
  }
  
  public function setBaseline(GoogleCloudPolicysimulatorV1ExplainedAccess $baseline)
  {
    $this->baseline = $baseline;
  }
  
  public function getBaseline()
  {
    return $this->baseline;
  }
  
  public function setSimulated(GoogleCloudPolicysimulatorV1ExplainedAccess $simulated)
  {
    $this->simulated = $simulated;
  }
  
  public function getSimulated()
  {
    return $this->simulated;
  }
}


class_alias(GoogleCloudPolicysimulatorV1AccessStateDiff::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1AccessStateDiff');
