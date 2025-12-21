<?php


namespace Google\Service\GKEHub;

class RBACRoleBindingActuationState extends \Google\Model
{
  protected $rbacrolebindingStatesType = RBACRoleBindingActuationRBACRoleBindingState::class;
  protected $rbacrolebindingStatesDataType = 'map';

  
  public function setRbacrolebindingStates($rbacrolebindingStates)
  {
    $this->rbacrolebindingStates = $rbacrolebindingStates;
  }
  
  public function getRbacrolebindingStates()
  {
    return $this->rbacrolebindingStates;
  }
}


class_alias(RBACRoleBindingActuationState::class, 'Google_Service_GKEHub_RBACRoleBindingActuationState');
