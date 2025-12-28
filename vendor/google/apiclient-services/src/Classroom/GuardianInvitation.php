<?php


namespace Google\Service\Classroom;

class GuardianInvitation extends \Google\Model
{
  
  public const STATE_GUARDIAN_INVITATION_STATE_UNSPECIFIED = 'GUARDIAN_INVITATION_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_COMPLETE = 'COMPLETE';
  
  public $creationTime;
  
  public $invitationId;
  
  public $invitedEmailAddress;
  
  public $state;
  
  public $studentId;

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setInvitationId($invitationId)
  {
    $this->invitationId = $invitationId;
  }
  
  public function getInvitationId()
  {
    return $this->invitationId;
  }
  
  public function setInvitedEmailAddress($invitedEmailAddress)
  {
    $this->invitedEmailAddress = $invitedEmailAddress;
  }
  
  public function getInvitedEmailAddress()
  {
    return $this->invitedEmailAddress;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GuardianInvitation::class, 'Google_Service_Classroom_GuardianInvitation');
