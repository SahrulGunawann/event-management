<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudOrgpolicyV2PolicySpecPolicyRuleStringValues extends \Google\Collection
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


class_alias(GoogleCloudOrgpolicyV2PolicySpecPolicyRuleStringValues::class, 'Google_Service_PolicySimulator_GoogleCloudOrgpolicyV2PolicySpecPolicyRuleStringValues');
