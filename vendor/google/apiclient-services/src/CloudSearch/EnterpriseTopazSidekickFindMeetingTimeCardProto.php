<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickFindMeetingTimeCardProto extends \Google\Collection
{
  protected $collection_key = 'skippedInvitees';
  protected $commonAvailableTimeSlotsType = EnterpriseTopazSidekickTimeSlot::class;
  protected $commonAvailableTimeSlotsDataType = 'array';
  protected $inviteesType = EnterpriseTopazSidekickPerson::class;
  protected $inviteesDataType = 'array';
  protected $requesterType = EnterpriseTopazSidekickPerson::class;
  protected $requesterDataType = '';
  protected $scheduledMeetingType = EnterpriseTopazSidekickScheduledMeeting::class;
  protected $scheduledMeetingDataType = '';
  protected $skippedInviteesType = EnterpriseTopazSidekickPerson::class;
  protected $skippedInviteesDataType = 'array';
  protected $timeBoundariesType = EnterpriseTopazSidekickTimeSlot::class;
  protected $timeBoundariesDataType = '';
  
  public $timezoneId;

  
  public function setCommonAvailableTimeSlots($commonAvailableTimeSlots)
  {
    $this->commonAvailableTimeSlots = $commonAvailableTimeSlots;
  }
  
  public function getCommonAvailableTimeSlots()
  {
    return $this->commonAvailableTimeSlots;
  }
  
  public function setInvitees($invitees)
  {
    $this->invitees = $invitees;
  }
  
  public function getInvitees()
  {
    return $this->invitees;
  }
  
  public function setRequester(EnterpriseTopazSidekickPerson $requester)
  {
    $this->requester = $requester;
  }
  
  public function getRequester()
  {
    return $this->requester;
  }
  
  public function setScheduledMeeting(EnterpriseTopazSidekickScheduledMeeting $scheduledMeeting)
  {
    $this->scheduledMeeting = $scheduledMeeting;
  }
  
  public function getScheduledMeeting()
  {
    return $this->scheduledMeeting;
  }
  
  public function setSkippedInvitees($skippedInvitees)
  {
    $this->skippedInvitees = $skippedInvitees;
  }
  
  public function getSkippedInvitees()
  {
    return $this->skippedInvitees;
  }
  
  public function setTimeBoundaries(EnterpriseTopazSidekickTimeSlot $timeBoundaries)
  {
    $this->timeBoundaries = $timeBoundaries;
  }
  
  public function getTimeBoundaries()
  {
    return $this->timeBoundaries;
  }
  
  public function setTimezoneId($timezoneId)
  {
    $this->timezoneId = $timezoneId;
  }
  
  public function getTimezoneId()
  {
    return $this->timezoneId;
  }
}


class_alias(EnterpriseTopazSidekickFindMeetingTimeCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickFindMeetingTimeCardProto');
