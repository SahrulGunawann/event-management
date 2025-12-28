<?php


namespace Google\Service\CloudKMS;

class KeyAccessJustificationsPolicyConfig extends \Google\Model
{
  protected $defaultKeyAccessJustificationPolicyType = KeyAccessJustificationsPolicy::class;
  protected $defaultKeyAccessJustificationPolicyDataType = '';
  
  public $name;

  
  public function setDefaultKeyAccessJustificationPolicy(KeyAccessJustificationsPolicy $defaultKeyAccessJustificationPolicy)
  {
    $this->defaultKeyAccessJustificationPolicy = $defaultKeyAccessJustificationPolicy;
  }
  
  public function getDefaultKeyAccessJustificationPolicy()
  {
    return $this->defaultKeyAccessJustificationPolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(KeyAccessJustificationsPolicyConfig::class, 'Google_Service_CloudKMS_KeyAccessJustificationsPolicyConfig');
