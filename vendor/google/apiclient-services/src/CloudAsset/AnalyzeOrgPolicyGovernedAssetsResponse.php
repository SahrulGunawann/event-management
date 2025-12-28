<?php


namespace Google\Service\CloudAsset;

class AnalyzeOrgPolicyGovernedAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'governedAssets';
  protected $constraintType = AnalyzerOrgPolicyConstraint::class;
  protected $constraintDataType = '';
  protected $governedAssetsType = GoogleCloudAssetV1AnalyzeOrgPolicyGovernedAssetsResponseGovernedAsset::class;
  protected $governedAssetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConstraint(AnalyzerOrgPolicyConstraint $constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setGovernedAssets($governedAssets)
  {
    $this->governedAssets = $governedAssets;
  }
  
  public function getGovernedAssets()
  {
    return $this->governedAssets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(AnalyzeOrgPolicyGovernedAssetsResponse::class, 'Google_Service_CloudAsset_AnalyzeOrgPolicyGovernedAssetsResponse');
