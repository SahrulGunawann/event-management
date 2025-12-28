<?php


namespace Google\Service\CloudAsset;

class AnalyzeOrgPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'orgPolicyResults';
  protected $constraintType = AnalyzerOrgPolicyConstraint::class;
  protected $constraintDataType = '';
  
  public $nextPageToken;
  protected $orgPolicyResultsType = OrgPolicyResult::class;
  protected $orgPolicyResultsDataType = 'array';

  
  public function setConstraint(AnalyzerOrgPolicyConstraint $constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOrgPolicyResults($orgPolicyResults)
  {
    $this->orgPolicyResults = $orgPolicyResults;
  }
  
  public function getOrgPolicyResults()
  {
    return $this->orgPolicyResults;
  }
}


class_alias(AnalyzeOrgPoliciesResponse::class, 'Google_Service_CloudAsset_AnalyzeOrgPoliciesResponse');
