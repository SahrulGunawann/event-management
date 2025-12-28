<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoringDataTypeResult extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_DATA_TYPE_APPROXIMATE_LOCATION = 'DATA_TYPE_APPROXIMATE_LOCATION';
  
  public const DATA_TYPE_DATA_TYPE_PRECISE_LOCATION = 'DATA_TYPE_PRECISE_LOCATION';
  
  public const DATA_TYPE_DATA_TYPE_PERSONAL_NAME = 'DATA_TYPE_PERSONAL_NAME';
  
  public const DATA_TYPE_DATA_TYPE_EMAIL_ADDRESS = 'DATA_TYPE_EMAIL_ADDRESS';
  
  public const DATA_TYPE_DATA_TYPE_USER_IDS = 'DATA_TYPE_USER_IDS';
  
  public const DATA_TYPE_DATA_TYPE_PHYSICAL_ADDRESS = 'DATA_TYPE_PHYSICAL_ADDRESS';
  
  public const DATA_TYPE_DATA_TYPE_PHONE_NUMBER = 'DATA_TYPE_PHONE_NUMBER';
  
  public const DATA_TYPE_DATA_TYPE_RACE_AND_ETHNICITY = 'DATA_TYPE_RACE_AND_ETHNICITY';
  
  public const DATA_TYPE_DATA_TYPE_POLITICAL_OR_RELIGIOUS_BELIEFS = 'DATA_TYPE_POLITICAL_OR_RELIGIOUS_BELIEFS';
  
  public const DATA_TYPE_DATA_TYPE_SEXUAL_ORIENTATION = 'DATA_TYPE_SEXUAL_ORIENTATION';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_PERSONAL_INFO = 'DATA_TYPE_OTHER_PERSONAL_INFO';
  
  public const DATA_TYPE_DATA_TYPE_PAYMENT_INFO = 'DATA_TYPE_PAYMENT_INFO';
  
  public const DATA_TYPE_DATA_TYPE_PURCHASE_HISTORY = 'DATA_TYPE_PURCHASE_HISTORY';
  
  public const DATA_TYPE_DATA_TYPE_CREDIT_SCORE = 'DATA_TYPE_CREDIT_SCORE';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_FINANCIAL_INFO = 'DATA_TYPE_OTHER_FINANCIAL_INFO';
  
  public const DATA_TYPE_DATA_TYPE_HEALTH_INFO = 'DATA_TYPE_HEALTH_INFO';
  
  public const DATA_TYPE_DATA_TYPE_FITNESS_INFO = 'DATA_TYPE_FITNESS_INFO';
  
  public const DATA_TYPE_DATA_TYPE_EMAILS = 'DATA_TYPE_EMAILS';
  
  public const DATA_TYPE_DATA_TYPE_TEXT_MESSAGES = 'DATA_TYPE_TEXT_MESSAGES';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_IN_APP_MESSAGES = 'DATA_TYPE_OTHER_IN_APP_MESSAGES';
  
  public const DATA_TYPE_DATA_TYPE_PHOTOS = 'DATA_TYPE_PHOTOS';
  
  public const DATA_TYPE_DATA_TYPE_VIDEOS = 'DATA_TYPE_VIDEOS';
  
  public const DATA_TYPE_DATA_TYPE_VOICE_OR_SOUND_RECORDINGS = 'DATA_TYPE_VOICE_OR_SOUND_RECORDINGS';
  
  public const DATA_TYPE_DATA_TYPE_MUSIC_FILES = 'DATA_TYPE_MUSIC_FILES';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_AUDIO_FILES = 'DATA_TYPE_OTHER_AUDIO_FILES';
  
  public const DATA_TYPE_DATA_TYPE_FILES_AND_DOCS = 'DATA_TYPE_FILES_AND_DOCS';
  
  public const DATA_TYPE_DATA_TYPE_CALENDAR_EVENTS = 'DATA_TYPE_CALENDAR_EVENTS';
  
  public const DATA_TYPE_DATA_TYPE_CONTACTS = 'DATA_TYPE_CONTACTS';
  
  public const DATA_TYPE_DATA_TYPE_APP_INTERACTIONS = 'DATA_TYPE_APP_INTERACTIONS';
  
  public const DATA_TYPE_DATA_TYPE_IN_APP_SEARCH_HISTORY = 'DATA_TYPE_IN_APP_SEARCH_HISTORY';
  
  public const DATA_TYPE_DATA_TYPE_INSTALLED_APPS = 'DATA_TYPE_INSTALLED_APPS';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_USER_GENERATED_CONTENT = 'DATA_TYPE_OTHER_USER_GENERATED_CONTENT';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_ACTIONS = 'DATA_TYPE_OTHER_ACTIONS';
  
  public const DATA_TYPE_DATA_TYPE_WEB_BROWSING_HISTORY = 'DATA_TYPE_WEB_BROWSING_HISTORY';
  
  public const DATA_TYPE_DATA_TYPE_CRASH_LOGS = 'DATA_TYPE_CRASH_LOGS';
  
  public const DATA_TYPE_DATA_TYPE_PERFORMANCE_DIAGNOSTICS = 'DATA_TYPE_PERFORMANCE_DIAGNOSTICS';
  
  public const DATA_TYPE_DATA_TYPE_OTHER_APP_PERFORMANCE_DATA = 'DATA_TYPE_OTHER_APP_PERFORMANCE_DATA';
  
  public const DATA_TYPE_DATA_TYPE_DEVICE_OR_OTHER_IDS = 'DATA_TYPE_DEVICE_OR_OTHER_IDS';
  
  public $dataType;
  protected $dataTypeEvidenceType = GoogleChecksReportV1alphaDataTypeEvidence::class;
  protected $dataTypeEvidenceDataType = '';
  protected $metadataType = GoogleChecksReportV1alphaDataMonitoringResultMetadata::class;
  protected $metadataDataType = '';

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDataTypeEvidence(GoogleChecksReportV1alphaDataTypeEvidence $dataTypeEvidence)
  {
    $this->dataTypeEvidence = $dataTypeEvidence;
  }
  
  public function getDataTypeEvidence()
  {
    return $this->dataTypeEvidence;
  }
  
  public function setMetadata(GoogleChecksReportV1alphaDataMonitoringResultMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoringDataTypeResult::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoringDataTypeResult');
