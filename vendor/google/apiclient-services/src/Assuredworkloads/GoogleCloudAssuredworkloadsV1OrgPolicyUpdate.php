<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1OrgPolicyUpdate extends \Google\Model
{
  protected $appliedPolicyType = GoogleCloudAssuredworkloadsV1OrgPolicy::class;
  protected $appliedPolicyDataType = '';
  protected $suggestedPolicyType = GoogleCloudAssuredworkloadsV1OrgPolicy::class;
  protected $suggestedPolicyDataType = '';

  
  public function setAppliedPolicy(GoogleCloudAssuredworkloadsV1OrgPolicy $appliedPolicy)
  {
    $this->appliedPolicy = $appliedPolicy;
  }
  
  public function getAppliedPolicy()
  {
    return $this->appliedPolicy;
  }
  
  public function setSuggestedPolicy(GoogleCloudAssuredworkloadsV1OrgPolicy $suggestedPolicy)
  {
    $this->suggestedPolicy = $suggestedPolicy;
  }
  
  public function getSuggestedPolicy()
  {
    return $this->suggestedPolicy;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1OrgPolicyUpdate::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1OrgPolicyUpdate');
