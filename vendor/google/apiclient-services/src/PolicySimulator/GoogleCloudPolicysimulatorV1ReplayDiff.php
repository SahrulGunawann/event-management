<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ReplayDiff extends \Google\Model
{
  protected $accessDiffType = GoogleCloudPolicysimulatorV1AccessStateDiff::class;
  protected $accessDiffDataType = '';

  
  public function setAccessDiff(GoogleCloudPolicysimulatorV1AccessStateDiff $accessDiff)
  {
    $this->accessDiff = $accessDiff;
  }
  
  public function getAccessDiff()
  {
    return $this->accessDiff;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ReplayDiff::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ReplayDiff');
