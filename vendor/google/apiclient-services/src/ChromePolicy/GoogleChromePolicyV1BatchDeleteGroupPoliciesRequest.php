<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1BatchDeleteGroupPoliciesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleChromePolicyV1DeleteGroupPolicyRequest::class;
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


class_alias(GoogleChromePolicyV1BatchDeleteGroupPoliciesRequest::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1BatchDeleteGroupPoliciesRequest');
