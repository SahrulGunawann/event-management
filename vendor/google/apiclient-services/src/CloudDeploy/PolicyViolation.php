<?php


namespace Google\Service\CloudDeploy;

class PolicyViolation extends \Google\Collection
{
  protected $collection_key = 'policyViolationDetails';
  protected $policyViolationDetailsType = PolicyViolationDetails::class;
  protected $policyViolationDetailsDataType = 'array';

  
  public function setPolicyViolationDetails($policyViolationDetails)
  {
    $this->policyViolationDetails = $policyViolationDetails;
  }
  
  public function getPolicyViolationDetails()
  {
    return $this->policyViolationDetails;
  }
}


class_alias(PolicyViolation::class, 'Google_Service_CloudDeploy_PolicyViolation');
