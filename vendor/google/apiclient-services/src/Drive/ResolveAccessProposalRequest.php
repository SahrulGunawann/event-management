<?php


namespace Google\Service\Drive;

class ResolveAccessProposalRequest extends \Google\Collection
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ACCEPT = 'ACCEPT';
  
  public const ACTION_DENY = 'DENY';
  protected $collection_key = 'role';
  
  public $action;
  
  public $role;
  
  public $sendNotification;
  
  public $view;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setSendNotification($sendNotification)
  {
    $this->sendNotification = $sendNotification;
  }
  
  public function getSendNotification()
  {
    return $this->sendNotification;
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


class_alias(ResolveAccessProposalRequest::class, 'Google_Service_Drive_ResolveAccessProposalRequest');
