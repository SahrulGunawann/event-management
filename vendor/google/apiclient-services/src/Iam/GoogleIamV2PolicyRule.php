<?php


namespace Google\Service\Iam;

class GoogleIamV2PolicyRule extends \Google\Model
{
  protected $denyRuleType = GoogleIamV2DenyRule::class;
  protected $denyRuleDataType = '';
  
  public $description;

  
  public function setDenyRule(GoogleIamV2DenyRule $denyRule)
  {
    $this->denyRule = $denyRule;
  }
  
  public function getDenyRule()
  {
    return $this->denyRule;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(GoogleIamV2PolicyRule::class, 'Google_Service_Iam_GoogleIamV2PolicyRule');
