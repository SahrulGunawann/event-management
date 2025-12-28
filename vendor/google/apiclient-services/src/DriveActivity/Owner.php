<?php


namespace Google\Service\DriveActivity;

class Owner extends \Google\Model
{
  protected $domainType = Domain::class;
  protected $domainDataType = '';
  protected $driveType = DriveReference::class;
  protected $driveDataType = '';
  protected $teamDriveType = TeamDriveReference::class;
  protected $teamDriveDataType = '';
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setDomain(Domain $domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setDrive(DriveReference $drive)
  {
    $this->drive = $drive;
  }
  
  public function getDrive()
  {
    return $this->drive;
  }
  
  public function setTeamDrive(TeamDriveReference $teamDrive)
  {
    $this->teamDrive = $teamDrive;
  }
  
  public function getTeamDrive()
  {
    return $this->teamDrive;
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


class_alias(Owner::class, 'Google_Service_DriveActivity_Owner');
