<?php


namespace Google\Service\ParameterManager;

class ResourcePolicyMember extends \Google\Model
{
  
  public $iamPolicyNamePrincipal;
  
  public $iamPolicyUidPrincipal;

  
  public function setIamPolicyNamePrincipal($iamPolicyNamePrincipal)
  {
    $this->iamPolicyNamePrincipal = $iamPolicyNamePrincipal;
  }
  
  public function getIamPolicyNamePrincipal()
  {
    return $this->iamPolicyNamePrincipal;
  }
  
  public function setIamPolicyUidPrincipal($iamPolicyUidPrincipal)
  {
    $this->iamPolicyUidPrincipal = $iamPolicyUidPrincipal;
  }
  
  public function getIamPolicyUidPrincipal()
  {
    return $this->iamPolicyUidPrincipal;
  }
}


class_alias(ResourcePolicyMember::class, 'Google_Service_ParameterManager_ResourcePolicyMember');
