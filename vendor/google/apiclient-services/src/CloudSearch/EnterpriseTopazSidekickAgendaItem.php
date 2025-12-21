<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAgendaItem extends \Google\Model
{
  protected $conflictedGroupType = EnterpriseTopazSidekickConflictingEventsCardProto::class;
  protected $conflictedGroupDataType = '';
  protected $gapBeforeType = EnterpriseTopazSidekickGap::class;
  protected $gapBeforeDataType = '';
  protected $meetingType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $meetingDataType = '';

  
  public function setConflictedGroup(EnterpriseTopazSidekickConflictingEventsCardProto $conflictedGroup)
  {
    $this->conflictedGroup = $conflictedGroup;
  }
  
  public function getConflictedGroup()
  {
    return $this->conflictedGroup;
  }
  
  public function setGapBefore(EnterpriseTopazSidekickGap $gapBefore)
  {
    $this->gapBefore = $gapBefore;
  }
  
  public function getGapBefore()
  {
    return $this->gapBefore;
  }
  
  public function setMeeting(EnterpriseTopazSidekickAgendaEntry $meeting)
  {
    $this->meeting = $meeting;
  }
  
  public function getMeeting()
  {
    return $this->meeting;
  }
}


class_alias(EnterpriseTopazSidekickAgendaItem::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAgendaItem');
