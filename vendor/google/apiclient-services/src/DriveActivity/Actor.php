<?php


namespace Google\Service\DriveActivity;

class Actor extends \Google\Model
{
  protected $administratorType = Administrator::class;
  protected $administratorDataType = '';
  protected $anonymousType = AnonymousUser::class;
  protected $anonymousDataType = '';
  protected $impersonationType = Impersonation::class;
  protected $impersonationDataType = '';
  protected $systemType = SystemEvent::class;
  protected $systemDataType = '';
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setAdministrator(Administrator $administrator)
  {
    $this->administrator = $administrator;
  }
  
  public function getAdministrator()
  {
    return $this->administrator;
  }
  
  public function setAnonymous(AnonymousUser $anonymous)
  {
    $this->anonymous = $anonymous;
  }
  
  public function getAnonymous()
  {
    return $this->anonymous;
  }
  
  public function setImpersonation(Impersonation $impersonation)
  {
    $this->impersonation = $impersonation;
  }
  
  public function getImpersonation()
  {
    return $this->impersonation;
  }
  
  public function setSystem(SystemEvent $system)
  {
    $this->system = $system;
  }
  
  public function getSystem()
  {
    return $this->system;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(Actor::class, 'Google_Service_DriveActivity_Actor');
