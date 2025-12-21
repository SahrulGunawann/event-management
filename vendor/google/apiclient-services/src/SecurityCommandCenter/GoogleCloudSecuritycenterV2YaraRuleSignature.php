<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2YaraRuleSignature extends \Google\Model
{
  
  public $yaraRule;

  
  public function setYaraRule($yaraRule)
  {
    $this->yaraRule = $yaraRule;
  }
  
  public function getYaraRule()
  {
    return $this->yaraRule;
  }
}


class_alias(GoogleCloudSecuritycenterV2YaraRuleSignature::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2YaraRuleSignature');
