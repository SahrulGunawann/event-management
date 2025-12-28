<?php


namespace Google\Service\Calendar;

class Calendar extends \Google\Model
{
  
  public $autoAcceptInvitations;
  protected $conferencePropertiesType = ConferenceProperties::class;
  protected $conferencePropertiesDataType = '';
  
  public $dataOwner;
  
  public $description;
  
  public $etag;
  
  public $id;
  
  public $kind;
  
  public $location;
  
  public $summary;
  
  public $timeZone;

  
  public function setAutoAcceptInvitations($autoAcceptInvitations)
  {
    $this->autoAcceptInvitations = $autoAcceptInvitations;
  }
  
  public function getAutoAcceptInvitations()
  {
    return $this->autoAcceptInvitations;
  }
  
  public function setConferenceProperties(ConferenceProperties $conferenceProperties)
  {
    $this->conferenceProperties = $conferenceProperties;
  }
  
  public function getConferenceProperties()
  {
    return $this->conferenceProperties;
  }
  
  public function setDataOwner($dataOwner)
  {
    $this->dataOwner = $dataOwner;
  }
  
  public function getDataOwner()
  {
    return $this->dataOwner;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(Calendar::class, 'Google_Service_Calendar_Calendar');
