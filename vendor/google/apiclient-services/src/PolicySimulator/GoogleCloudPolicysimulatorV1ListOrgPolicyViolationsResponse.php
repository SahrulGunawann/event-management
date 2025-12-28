<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsResponse extends \Google\Collection
{
  protected $collection_key = 'orgPolicyViolations';
  
  public $nextPageToken;
  protected $orgPolicyViolationsType = GoogleCloudPolicysimulatorV1OrgPolicyViolation::class;
  protected $orgPolicyViolationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOrgPolicyViolations($orgPolicyViolations)
  {
    $this->orgPolicyViolations = $orgPolicyViolations;
  }
  
  public function getOrgPolicyViolations()
  {
    return $this->orgPolicyViolations;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsResponse::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsResponse');
