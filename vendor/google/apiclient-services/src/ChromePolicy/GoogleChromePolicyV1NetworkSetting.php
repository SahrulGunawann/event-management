<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1NetworkSetting extends \Google\Model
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


class_alias(GoogleChromePolicyV1NetworkSetting::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1NetworkSetting');
