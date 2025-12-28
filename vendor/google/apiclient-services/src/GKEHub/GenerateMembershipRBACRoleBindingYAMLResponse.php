<?php


namespace Google\Service\GKEHub;

class GenerateMembershipRBACRoleBindingYAMLResponse extends \Google\Model
{
  
  public $roleBindingsYaml;

  
  public function setRoleBindingsYaml($roleBindingsYaml)
  {
    $this->roleBindingsYaml = $roleBindingsYaml;
  }
  
  public function getRoleBindingsYaml()
  {
    return $this->roleBindingsYaml;
  }
}


class_alias(GenerateMembershipRBACRoleBindingYAMLResponse::class, 'Google_Service_GKEHub_GenerateMembershipRBACRoleBindingYAMLResponse');
