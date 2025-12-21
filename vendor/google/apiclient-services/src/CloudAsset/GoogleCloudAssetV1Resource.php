<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1Resource extends \Google\Model
{
  protected $analysisStateType = IamPolicyAnalysisState::class;
  protected $analysisStateDataType = '';
  
  public $fullResourceName;

  
  public function setAnalysisState(IamPolicyAnalysisState $analysisState)
  {
    $this->analysisState = $analysisState;
  }
  
  public function getAnalysisState()
  {
    return $this->analysisState;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(GoogleCloudAssetV1Resource::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1Resource');
