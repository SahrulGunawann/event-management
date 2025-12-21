<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRuleStringValues extends \Google\Collection
{
  protected $collection_key = 'deniedValues';
  
  public $allowedValues;
  
  public $deniedValues;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setDeniedValues($deniedValues)
  {
    $this->deniedValues = $deniedValues;
  }
  
  public function getDeniedValues()
  {
    return $this->deniedValues;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRuleStringValues::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1OrgPolicyPolicyRuleStringValues');
