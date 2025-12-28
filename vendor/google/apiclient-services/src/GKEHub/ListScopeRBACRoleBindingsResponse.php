<?php


namespace Google\Service\GKEHub;

class ListScopeRBACRoleBindingsResponse extends \Google\Collection
{
  protected $collection_key = 'rbacrolebindings';
  
  public $nextPageToken;
  protected $rbacrolebindingsType = RBACRoleBinding::class;
  protected $rbacrolebindingsDataType = 'array';

  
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
}


class_alias(ListScopeRBACRoleBindingsResponse::class, 'Google_Service_GKEHub_ListScopeRBACRoleBindingsResponse');
