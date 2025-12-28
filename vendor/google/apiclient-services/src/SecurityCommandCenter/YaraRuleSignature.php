<?php


namespace Google\Service\SecurityCommandCenter;

class YaraRuleSignature extends \Google\Model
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


class_alias(YaraRuleSignature::class, 'Google_Service_SecurityCommandCenter_YaraRuleSignature');
