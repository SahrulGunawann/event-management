<?php


namespace Google\Service\GKEHub;

class ListMembershipRBACRoleBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $rbacrolebindingsType = RBACRoleBinding::class;
  protected $rbacrolebindingsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRbacrolebindings($rbacrolebindings)
  {
    $this->rbacrolebindings = $rbacrolebindings;
  }
  
  public function getRbacrolebindings()
  {
    return $this->rbacrolebindings;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListMembershipRBACRoleBindingsResponse::class, 'Google_Service_GKEHub_ListMembershipRBACRoleBindingsResponse');
