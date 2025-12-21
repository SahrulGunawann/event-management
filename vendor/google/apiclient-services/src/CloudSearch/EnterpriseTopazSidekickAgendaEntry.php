<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAgendaEntry extends \Google\Collection
{
  
  public const CHRONOLOGY_STALE = 'STALE';
  
  public const CHRONOLOGY_ALL_DAY = 'ALL_DAY';
  
  public const CHRONOLOGY_PAST = 'PAST';
  
  public const CHRONOLOGY_RECENTLY_PAST = 'RECENTLY_PAST';
  
  public const CHRONOLOGY_PRESENT = 'PRESENT';
  
  public const CHRONOLOGY_NEAR_FUTURE = 'NEAR_FUTURE';
  
  public const CHRONOLOGY_FUTURE = 'FUTURE';
  
  public const CURRENT_USER_ATTENDING_STATUS_AWAITING = 'AWAITING';
  
  public const CURRENT_USER_ATTENDING_STATUS_YES = 'YES';
  
  public const CURRENT_USER_ATTENDING_STATUS_NO = 'NO';
  
  public const CURRENT_USER_ATTENDING_STATUS_MAYBE = 'MAYBE';
  protected $collection_key = 'invitee';
  
  public $agendaItemUrl;
  
  public $chronology;
  protected $creatorType = EnterpriseTopazSidekickPerson::class;
  protected $creatorDataType = '';
  
  public $currentUserAttendingStatus;
  
  public $description;
  protected $documentType = EnterpriseTopazSidekickCommonDocument::class;
  protected $documentDataType = 'array';
  
  public $endDate;
  
  public $endTime;
  
  public $endTimeMs;
  
  public $eventId;
  
  public $guestsCanInviteOthers;
  
  public $guestsCanModify;
  
  public $guestsCanSeeGuests;
  
  public $hangoutId;
  
  public $hangoutUrl;
  protected $inviteeType = EnterpriseTopazSidekickPerson::class;
  protected $inviteeDataType = 'array';
  
  public $isAllDay;
  
  public $lastModificationTimeMs;
  
  public $location;
  
  public $notifyToUser;
  
  public $otherAttendeesExcluded;
  
  public $requesterIsOwner;
  
  public $showFullEventDetailsToUse;
  
  public $startDate;
  
  public $startTime;
  
  public $startTimeMs;
  
  public $timeZone;
  
  public $title;

  
  public function setAgendaItemUrl($agendaItemUrl)
  {
    $this->agendaItemUrl = $agendaItemUrl;
  }
  
  public function getAgendaItemUrl()
  {
    return $this->agendaItemUrl;
  }
  
  public function setChronology($chronology)
  {
    $this->chronology = $chronology;
  }
  
  public function getChronology()
  {
    return $this->chronology;
  }
  
  public function setCreator(EnterpriseTopazSidekickPerson $creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setCurrentUserAttendingStatus($currentUserAttendingStatus)
  {
    $this->currentUserAttendingStatus = $currentUserAttendingStatus;
  }
  
  public function getCurrentUserAttendingStatus()
  {
    return $this->currentUserAttendingStatus;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEndTimeMs($endTimeMs)
  {
    $this->endTimeMs = $endTimeMs;
  }
  
  public function getEndTimeMs()
  {
    return $this->endTimeMs;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setGuestsCanInviteOthers($guestsCanInviteOthers)
  {
    $this->guestsCanInviteOthers = $guestsCanInviteOthers;
  }
  
  public function getGuestsCanInviteOthers()
  {
    return $this->guestsCanInviteOthers;
  }
  
  public function setGuestsCanModify($guestsCanModify)
  {
    $this->guestsCanModify = $guestsCanModify;
  }
  
  public function getGuestsCanModify()
  {
    return $this->guestsCanModify;
  }
  
  public function setGuestsCanSeeGuests($guestsCanSeeGuests)
  {
    $this->guestsCanSeeGuests = $guestsCanSeeGuests;
  }
  
  public function getGuestsCanSeeGuests()
  {
    return $this->guestsCanSeeGuests;
  }
  
  public function setHangoutId($hangoutId)
  {
    $this->hangoutId = $hangoutId;
  }
  
  public function getHangoutId()
  {
    return $this->hangoutId;
  }
  
  public function setHangoutUrl($hangoutUrl)
  {
    $this->hangoutUrl = $hangoutUrl;
  }
  
  public function getHangoutUrl()
  {
    return $this->hangoutUrl;
  }
  
  public function setInvitee($invitee)
  {
    $this->invitee = $invitee;
  }
  
  public function getInvitee()
  {
    return $this->invitee;
  }
  
  public function setIsAllDay($isAllDay)
  {
    $this->isAllDay = $isAllDay;
  }
  
  public function getIsAllDay()
  {
    return $this->isAllDay;
  }
  
  public function setLastModificationTimeMs($lastModificationTimeMs)
  {
    $this->lastModificationTimeMs = $lastModificationTimeMs;
  }
  
  public function getLastModificationTimeMs()
  {
    return $this->lastModificationTimeMs;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNotifyToUser($notifyToUser)
  {
    $this->notifyToUser = $notifyToUser;
  }
  
  public function getNotifyToUser()
  {
    return $this->notifyToUser;
  }
  
  public function setOtherAttendeesExcluded($otherAttendeesExcluded)
  {
    $this->otherAttendeesExcluded = $otherAttendeesExcluded;
  }
  
  public function getOtherAttendeesExcluded()
  {
    return $this->otherAttendeesExcluded;
  }
  
  public function setRequesterIsOwner($requesterIsOwner)
  {
    $this->requesterIsOwner = $requesterIsOwner;
  }
  
  public function getRequesterIsOwner()
  {
    return $this->requesterIsOwner;
  }
  
  public function setShowFullEventDetailsToUse($showFullEventDetailsToUse)
  {
    $this->showFullEventDetailsToUse = $showFullEventDetailsToUse;
  }
  
  public function getShowFullEventDetailsToUse()
  {
    return $this->showFullEventDetailsToUse;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStartTimeMs($startTimeMs)
  {
    $this->startTimeMs = $startTimeMs;
  }
  
  public function getStartTimeMs()
  {
    return $this->startTimeMs;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(EnterpriseTopazSidekickAgendaEntry::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAgendaEntry');
