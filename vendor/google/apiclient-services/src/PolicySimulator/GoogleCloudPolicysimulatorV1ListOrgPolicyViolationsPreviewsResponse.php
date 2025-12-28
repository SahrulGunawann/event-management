<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsPreviewsResponse extends \Google\Collection
{
  protected $collection_key = 'orgPolicyViolationsPreviews';
  
  public $nextPageToken;
  protected $orgPolicyViolationsPreviewsType = GoogleCloudPolicysimulatorV1OrgPolicyViolationsPreview::class;
  protected $orgPolicyViolationsPreviewsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOrgPolicyViolationsPreviews($orgPolicyViolationsPreviews)
  {
    $this->orgPolicyViolationsPreviews = $orgPolicyViolationsPreviews;
  }
  
  public function getOrgPolicyViolationsPreviews()
  {
    return $this->orgPolicyViolationsPreviews;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsPreviewsResponse::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ListOrgPolicyViolationsPreviewsResponse');
