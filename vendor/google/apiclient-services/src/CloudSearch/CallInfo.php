<?php


namespace Google\Service\CloudSearch;

class CallInfo extends \Google\Collection
{
  protected $collection_key = 'youTubeBroadcastSessionInfos';
  protected $abuseReportingConfigType = AbuseReportingConfig::class;
  protected $abuseReportingConfigDataType = '';
  protected $artifactOwnerType = UserDisplayInfo::class;
  protected $artifactOwnerDataType = '';
  protected $attachedDocumentsType = DocumentInfo::class;
  protected $attachedDocumentsDataType = 'array';
  
  public $availableAccessTypes;
  
  public $availableAnnotationToolTypes;
  protected $availableReactionsType = ReactionInfo::class;
  protected $availableReactionsDataType = 'array';
  protected $broadcastSessionInfoType = BroadcastSessionInfo::class;
  protected $broadcastSessionInfoDataType = '';
  
  public $calendarEventId;
  protected $coActivityType = CoActivity::class;
  protected $coActivityDataType = '';
  protected $collaborationType = Collaboration::class;
  protected $collaborationDataType = '';
  protected $cseInfoType = CseInfo::class;
  protected $cseInfoDataType = '';
  
  public $maxJoinedDevices;
  
  public $organizationName;
  protected $paygateInfoType = PaygateInfo::class;
  protected $paygateInfoDataType = '';
  protected $presenterType = Presenter::class;
  protected $presenterDataType = '';
  protected $recordingInfoType = RecordingInfo::class;
  protected $recordingInfoDataType = '';
  protected $recordingSessionInfoType = RecordingSessionInfo::class;
  protected $recordingSessionInfoDataType = '';
  protected $settingsType = CallSettings::class;
  protected $settingsDataType = '';
  protected $streamingSessionsType = StreamingSessionInfo::class;
  protected $streamingSessionsDataType = 'array';
  protected $transcriptionSessionInfoType = TranscriptionSessionInfo::class;
  protected $transcriptionSessionInfoDataType = '';
  
  public $viewerCount;
  protected $youTubeBroadcastSessionInfosType = YouTubeBroadcastSessionInfo::class;
  protected $youTubeBroadcastSessionInfosDataType = 'array';

  
  public function setAbuseReportingConfig(AbuseReportingConfig $abuseReportingConfig)
  {
    $this->abuseReportingConfig = $abuseReportingConfig;
  }
  
  public function getAbuseReportingConfig()
  {
    return $this->abuseReportingConfig;
  }
  
  public function setArtifactOwner(UserDisplayInfo $artifactOwner)
  {
    $this->artifactOwner = $artifactOwner;
  }
  
  public function getArtifactOwner()
  {
    return $this->artifactOwner;
  }
  
  public function setAttachedDocuments($attachedDocuments)
  {
    $this->attachedDocuments = $attachedDocuments;
  }
  
  public function getAttachedDocuments()
  {
    return $this->attachedDocuments;
  }
  
  public function setAvailableAccessTypes($availableAccessTypes)
  {
    $this->availableAccessTypes = $availableAccessTypes;
  }
  
  public function getAvailableAccessTypes()
  {
    return $this->availableAccessTypes;
  }
  
  public function setAvailableAnnotationToolTypes($availableAnnotationToolTypes)
  {
    $this->availableAnnotationToolTypes = $availableAnnotationToolTypes;
  }
  
  public function getAvailableAnnotationToolTypes()
  {
    return $this->availableAnnotationToolTypes;
  }
  
  public function setAvailableReactions($availableReactions)
  {
    $this->availableReactions = $availableReactions;
  }
  
  public function getAvailableReactions()
  {
    return $this->availableReactions;
  }
  
  public function setBroadcastSessionInfo(BroadcastSessionInfo $broadcastSessionInfo)
  {
    $this->broadcastSessionInfo = $broadcastSessionInfo;
  }
  
  public function getBroadcastSessionInfo()
  {
    return $this->broadcastSessionInfo;
  }
  
  public function setCalendarEventId($calendarEventId)
  {
    $this->calendarEventId = $calendarEventId;
  }
  
  public function getCalendarEventId()
  {
    return $this->calendarEventId;
  }
  
  public function setCoActivity(CoActivity $coActivity)
  {
    $this->coActivity = $coActivity;
  }
  
  public function getCoActivity()
  {
    return $this->coActivity;
  }
  
  public function setCollaboration(Collaboration $collaboration)
  {
    $this->collaboration = $collaboration;
  }
  
  public function getCollaboration()
  {
    return $this->collaboration;
  }
  
  public function setCseInfo(CseInfo $cseInfo)
  {
    $this->cseInfo = $cseInfo;
  }
  
  public function getCseInfo()
  {
    return $this->cseInfo;
  }
  
  public function setMaxJoinedDevices($maxJoinedDevices)
  {
    $this->maxJoinedDevices = $maxJoinedDevices;
  }
  
  public function getMaxJoinedDevices()
  {
    return $this->maxJoinedDevices;
  }
  
  public function setOrganizationName($organizationName)
  {
    $this->organizationName = $organizationName;
  }
  
  public function getOrganizationName()
  {
    return $this->organizationName;
  }
  
  public function setPaygateInfo(PaygateInfo $paygateInfo)
  {
    $this->paygateInfo = $paygateInfo;
  }
  
  public function getPaygateInfo()
  {
    return $this->paygateInfo;
  }
  
  public function setPresenter(Presenter $presenter)
  {
    $this->presenter = $presenter;
  }
  
  public function getPresenter()
  {
    return $this->presenter;
  }
  
  public function setRecordingInfo(RecordingInfo $recordingInfo)
  {
    $this->recordingInfo = $recordingInfo;
  }
  
  public function getRecordingInfo()
  {
    return $this->recordingInfo;
  }
  
  public function setRecordingSessionInfo(RecordingSessionInfo $recordingSessionInfo)
  {
    $this->recordingSessionInfo = $recordingSessionInfo;
  }
  
  public function getRecordingSessionInfo()
  {
    return $this->recordingSessionInfo;
  }
  
  public function setSettings(CallSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setStreamingSessions($streamingSessions)
  {
    $this->streamingSessions = $streamingSessions;
  }
  
  public function getStreamingSessions()
  {
    return $this->streamingSessions;
  }
  
  public function setTranscriptionSessionInfo(TranscriptionSessionInfo $transcriptionSessionInfo)
  {
    $this->transcriptionSessionInfo = $transcriptionSessionInfo;
  }
  
  public function getTranscriptionSessionInfo()
  {
    return $this->transcriptionSessionInfo;
  }
  
  public function setViewerCount($viewerCount)
  {
    $this->viewerCount = $viewerCount;
  }
  
  public function getViewerCount()
  {
    return $this->viewerCount;
  }
  
  public function setYouTubeBroadcastSessionInfos($youTubeBroadcastSessionInfos)
  {
    $this->youTubeBroadcastSessionInfos = $youTubeBroadcastSessionInfos;
  }
  
  public function getYouTubeBroadcastSessionInfos()
  {
    return $this->youTubeBroadcastSessionInfos;
  }
}


class_alias(CallInfo::class, 'Google_Service_CloudSearch_CallInfo');
