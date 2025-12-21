<?php


namespace Google\Service\Meet;

class ActiveConference extends \Google\Model
{
  
  public $conferenceRecord;

  
  public function setConferenceRecord($conferenceRecord)
  {
    $this->conferenceRecord = $conferenceRecord;
  }
  
  public function getConferenceRecord()
  {
    return $this->conferenceRecord;
  }
}


class_alias(ActiveConference::class, 'Google_Service_Meet_ActiveConference');
