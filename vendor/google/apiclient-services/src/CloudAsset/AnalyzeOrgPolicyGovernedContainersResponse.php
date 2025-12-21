<?php


namespace Google\Service\CloudAsset;

class AnalyzeOrgPolicyGovernedContainersResponse extends \Google\Collection
{
  protected $collection_key = 'governedContainers';
  protected $constraintType = AnalyzerOrgPolicyConstraint::class;
  protected $constraintDataType = '';
  protected $governedContainersType = GoogleCloudAssetV1GovernedContainer::class;
  protected $governedContainersDataType = 'array';
  
  public $nextPageToken;

  
  public function setConstraint(AnalyzerOrgPolicyConstraint $constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setGovernedContainers($governedContainers)
  {
    $this->governedContainers = $governedContainers;
  }
  
  public function getGovernedContainers()
  {
    return $this->governedContainers;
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


class_alias(AnalyzeOrgPolicyGovernedContainersResponse::class, 'Google_Service_CloudAsset_AnalyzeOrgPolicyGovernedContainersResponse');
