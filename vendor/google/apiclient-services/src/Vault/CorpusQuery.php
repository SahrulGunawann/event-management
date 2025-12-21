<?php


namespace Google\Service\Vault;

class CorpusQuery extends \Google\Model
{
  protected $calendarQueryType = HeldCalendarQuery::class;
  protected $calendarQueryDataType = '';
  protected $driveQueryType = HeldDriveQuery::class;
  protected $driveQueryDataType = '';
  protected $groupsQueryType = HeldGroupsQuery::class;
  protected $groupsQueryDataType = '';
  protected $hangoutsChatQueryType = HeldHangoutsChatQuery::class;
  protected $hangoutsChatQueryDataType = '';
  protected $mailQueryType = HeldMailQuery::class;
  protected $mailQueryDataType = '';
  protected $voiceQueryType = HeldVoiceQuery::class;
  protected $voiceQueryDataType = '';

  
  public function setCalendarQuery(HeldCalendarQuery $calendarQuery)
  {
    $this->calendarQuery = $calendarQuery;
  }
  
  public function getCalendarQuery()
  {
    return $this->calendarQuery;
  }
  
  public function setDriveQuery(HeldDriveQuery $driveQuery)
  {
    $this->driveQuery = $driveQuery;
  }
  
  public function getDriveQuery()
  {
    return $this->driveQuery;
  }
  
  public function setGroupsQuery(HeldGroupsQuery $groupsQuery)
  {
    $this->groupsQuery = $groupsQuery;
  }
  
  public function getGroupsQuery()
  {
    return $this->groupsQuery;
  }
  
  public function setHangoutsChatQuery(HeldHangoutsChatQuery $hangoutsChatQuery)
  {
    $this->hangoutsChatQuery = $hangoutsChatQuery;
  }
  
  public function getHangoutsChatQuery()
  {
    return $this->hangoutsChatQuery;
  }
  
  public function setMailQuery(HeldMailQuery $mailQuery)
  {
    $this->mailQuery = $mailQuery;
  }
  
  public function getMailQuery()
  {
    return $this->mailQuery;
  }
  
  public function setVoiceQuery(HeldVoiceQuery $voiceQuery)
  {
    $this->voiceQuery = $voiceQuery;
  }
  
  public function getVoiceQuery()
  {
    return $this->voiceQuery;
  }
}


class_alias(CorpusQuery::class, 'Google_Service_Vault_CorpusQuery');
