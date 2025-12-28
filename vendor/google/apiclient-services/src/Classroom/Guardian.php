<?php


namespace Google\Service\Classroom;

class Guardian extends \Google\Model
{
  
  public $guardianId;
  protected $guardianProfileType = UserProfile::class;
  protected $guardianProfileDataType = '';
  
  public $invitedEmailAddress;
  
  public $studentId;

  
  public function setGuardianId($guardianId)
  {
    $this->guardianId = $guardianId;
  }
  
  public function getGuardianId()
  {
    return $this->guardianId;
  }
  
  public function setGuardianProfile(UserProfile $guardianProfile)
  {
    $this->guardianProfile = $guardianProfile;
  }
  
  public function getGuardianProfile()
  {
    return $this->guardianProfile;
  }
  
  public function setInvitedEmailAddress($invitedEmailAddress)
  {
    $this->invitedEmailAddress = $invitedEmailAddress;
  }
  
  public function getInvitedEmailAddress()
  {
    return $this->invitedEmailAddress;
  }
  
  public function setStudentId($studentId)
  {
    $this->studentId = $studentId;
  }
  
  public function getStudentId()
  {
    return $this->studentId;
  }
}


class_alias(Guardian::class, 'Google_Service_Classroom_Guardian');
