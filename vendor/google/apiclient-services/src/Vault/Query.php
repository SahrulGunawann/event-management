<?php


namespace Google\Service\Vault;

class Query extends \Google\Model
{
  
  public const CORPUS_CORPUS_TYPE_UNSPECIFIED = 'CORPUS_TYPE_UNSPECIFIED';
  
  public const CORPUS_DRIVE = 'DRIVE';
  
  public const CORPUS_MAIL = 'MAIL';
  
  public const CORPUS_GROUPS = 'GROUPS';
  
  public const CORPUS_HANGOUTS_CHAT = 'HANGOUTS_CHAT';
  
  public const CORPUS_VOICE = 'VOICE';
  
  public const CORPUS_CALENDAR = 'CALENDAR';
  
  public const CORPUS_GEMINI = 'GEMINI';
  
  public const DATA_SCOPE_DATA_SCOPE_UNSPECIFIED = 'DATA_SCOPE_UNSPECIFIED';
  
  public const DATA_SCOPE_ALL_DATA = 'ALL_DATA';
  
  public const DATA_SCOPE_HELD_DATA = 'HELD_DATA';
  
  public const DATA_SCOPE_UNPROCESSED_DATA = 'UNPROCESSED_DATA';
  
  public const METHOD_SEARCH_METHOD_UNSPECIFIED = 'SEARCH_METHOD_UNSPECIFIED';
  
  public const METHOD_ACCOUNT = 'ACCOUNT';
  
  public const METHOD_ORG_UNIT = 'ORG_UNIT';
  
  public const METHOD_TEAM_DRIVE = 'TEAM_DRIVE';
  
  public const METHOD_ENTIRE_ORG = 'ENTIRE_ORG';
  
  public const METHOD_ROOM = 'ROOM';
  
  public const METHOD_SITES_URL = 'SITES_URL';
  
  public const METHOD_SHARED_DRIVE = 'SHARED_DRIVE';
  
  public const METHOD_DRIVE_DOCUMENT = 'DRIVE_DOCUMENT';
  
  public const SEARCH_METHOD_SEARCH_METHOD_UNSPECIFIED = 'SEARCH_METHOD_UNSPECIFIED';
  
  public const SEARCH_METHOD_ACCOUNT = 'ACCOUNT';
  
  public const SEARCH_METHOD_ORG_UNIT = 'ORG_UNIT';
  
  public const SEARCH_METHOD_TEAM_DRIVE = 'TEAM_DRIVE';
  
  public const SEARCH_METHOD_ENTIRE_ORG = 'ENTIRE_ORG';
  
  public const SEARCH_METHOD_ROOM = 'ROOM';
  
  public const SEARCH_METHOD_SITES_URL = 'SITES_URL';
  
  public const SEARCH_METHOD_SHARED_DRIVE = 'SHARED_DRIVE';
  
  public const SEARCH_METHOD_DRIVE_DOCUMENT = 'DRIVE_DOCUMENT';
  protected $accountInfoType = AccountInfo::class;
  protected $accountInfoDataType = '';
  protected $calendarOptionsType = CalendarOptions::class;
  protected $calendarOptionsDataType = '';
  
  public $corpus;
  
  public $dataScope;
  protected $driveDocumentInfoType = DriveDocumentInfo::class;
  protected $driveDocumentInfoDataType = '';
  protected $driveOptionsType = DriveOptions::class;
  protected $driveOptionsDataType = '';
  
  public $endTime;
  protected $geminiOptionsType = GeminiOptions::class;
  protected $geminiOptionsDataType = '';
  protected $hangoutsChatInfoType = HangoutsChatInfo::class;
  protected $hangoutsChatInfoDataType = '';
  protected $hangoutsChatOptionsType = HangoutsChatOptions::class;
  protected $hangoutsChatOptionsDataType = '';
  protected $mailOptionsType = MailOptions::class;
  protected $mailOptionsDataType = '';
  
  public $method;
  protected $orgUnitInfoType = OrgUnitInfo::class;
  protected $orgUnitInfoDataType = '';
  
  public $searchMethod;
  protected $sharedDriveInfoType = SharedDriveInfo::class;
  protected $sharedDriveInfoDataType = '';
  protected $sitesUrlInfoType = SitesUrlInfo::class;
  protected $sitesUrlInfoDataType = '';
  
  public $startTime;
  protected $teamDriveInfoType = TeamDriveInfo::class;
  protected $teamDriveInfoDataType = '';
  
  public $terms;
  
  public $timeZone;
  protected $voiceOptionsType = VoiceOptions::class;
  protected $voiceOptionsDataType = '';

  
  public function setAccountInfo(AccountInfo $accountInfo)
  {
    $this->accountInfo = $accountInfo;
  }
  
  public function getAccountInfo()
  {
    return $this->accountInfo;
  }
  
  public function setCalendarOptions(CalendarOptions $calendarOptions)
  {
    $this->calendarOptions = $calendarOptions;
  }
  
  public function getCalendarOptions()
  {
    return $this->calendarOptions;
  }
  
  public function setCorpus($corpus)
  {
    $this->corpus = $corpus;
  }
  
  public function getCorpus()
  {
    return $this->corpus;
  }
  
  public function setDataScope($dataScope)
  {
    $this->dataScope = $dataScope;
  }
  
  public function getDataScope()
  {
    return $this->dataScope;
  }
  
  public function setDriveDocumentInfo(DriveDocumentInfo $driveDocumentInfo)
  {
    $this->driveDocumentInfo = $driveDocumentInfo;
  }
  
  public function getDriveDocumentInfo()
  {
    return $this->driveDocumentInfo;
  }
  
  public function setDriveOptions(DriveOptions $driveOptions)
  {
    $this->driveOptions = $driveOptions;
  }
  
  public function getDriveOptions()
  {
    return $this->driveOptions;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setGeminiOptions(GeminiOptions $geminiOptions)
  {
    $this->geminiOptions = $geminiOptions;
  }
  
  public function getGeminiOptions()
  {
    return $this->geminiOptions;
  }
  
  public function setHangoutsChatInfo(HangoutsChatInfo $hangoutsChatInfo)
  {
    $this->hangoutsChatInfo = $hangoutsChatInfo;
  }
  
  public function getHangoutsChatInfo()
  {
    return $this->hangoutsChatInfo;
  }
  
  public function setHangoutsChatOptions(HangoutsChatOptions $hangoutsChatOptions)
  {
    $this->hangoutsChatOptions = $hangoutsChatOptions;
  }
  
  public function getHangoutsChatOptions()
  {
    return $this->hangoutsChatOptions;
  }
  
  public function setMailOptions(MailOptions $mailOptions)
  {
    $this->mailOptions = $mailOptions;
  }
  
  public function getMailOptions()
  {
    return $this->mailOptions;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setOrgUnitInfo(OrgUnitInfo $orgUnitInfo)
  {
    $this->orgUnitInfo = $orgUnitInfo;
  }
  
  public function getOrgUnitInfo()
  {
    return $this->orgUnitInfo;
  }
  
  public function setSearchMethod($searchMethod)
  {
    $this->searchMethod = $searchMethod;
  }
  
  public function getSearchMethod()
  {
    return $this->searchMethod;
  }
  
  public function setSharedDriveInfo(SharedDriveInfo $sharedDriveInfo)
  {
    $this->sharedDriveInfo = $sharedDriveInfo;
  }
  
  public function getSharedDriveInfo()
  {
    return $this->sharedDriveInfo;
  }
  
  public function setSitesUrlInfo(SitesUrlInfo $sitesUrlInfo)
  {
    $this->sitesUrlInfo = $sitesUrlInfo;
  }
  
  public function getSitesUrlInfo()
  {
    return $this->sitesUrlInfo;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTeamDriveInfo(TeamDriveInfo $teamDriveInfo)
  {
    $this->teamDriveInfo = $teamDriveInfo;
  }
  
  public function getTeamDriveInfo()
  {
    return $this->teamDriveInfo;
  }
  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setVoiceOptions(VoiceOptions $voiceOptions)
  {
    $this->voiceOptions = $voiceOptions;
  }
  
  public function getVoiceOptions()
  {
    return $this->voiceOptions;
  }
}


class_alias(Query::class, 'Google_Service_Vault_Query');
