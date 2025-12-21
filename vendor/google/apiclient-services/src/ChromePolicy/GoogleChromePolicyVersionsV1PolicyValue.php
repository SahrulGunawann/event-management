<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicyValue extends \Google\Model
{
  
  public $policySchema;
  
  public $value;

  
  public function setPolicySchema($policySchema)
  {
    $this->policySchema = $policySchema;
  }
  
  public function getPolicySchema()
  {
    return $this->policySchema;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicyValue::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicyValue');
