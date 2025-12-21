<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteVideoCallMetadata extends \Google\Model
{
  protected $meetingSpaceType = MeetingSpace::class;
  protected $meetingSpaceDataType = '';
  
  public $shouldNotRender;
  
  public $wasCreatedInCurrentGroup;

  
  public function setMeetingSpace(MeetingSpace $meetingSpace)
  {
    $this->meetingSpace = $meetingSpace;
  }
  
  public function getMeetingSpace()
  {
    return $this->meetingSpace;
  }
  
  public function setShouldNotRender($shouldNotRender)
  {
    $this->shouldNotRender = $shouldNotRender;
  }
  
  public function getShouldNotRender()
  {
    return $this->shouldNotRender;
  }
  
  public function setWasCreatedInCurrentGroup($wasCreatedInCurrentGroup)
  {
    $this->wasCreatedInCurrentGroup = $wasCreatedInCurrentGroup;
  }
  
  public function getWasCreatedInCurrentGroup()
  {
    return $this->wasCreatedInCurrentGroup;
  }
}


class_alias(AppsDynamiteVideoCallMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteVideoCallMetadata');
