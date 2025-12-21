<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1BatchModifyOrgUnitPoliciesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleChromePolicyV1ModifyOrgUnitPolicyRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleChromePolicyV1BatchModifyOrgUnitPoliciesRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1BatchModifyOrgUnitPoliciesRequest');
