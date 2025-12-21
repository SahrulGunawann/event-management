<?php


namespace Google\Service\Drive;

class AccessProposalRoleAndView extends \Google\Model
{
  
  public $role;
  
  public $view;

  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(AccessProposalRoleAndView::class, 'Google_Service_Drive_AccessProposalRoleAndView');
