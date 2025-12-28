<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfilePubSubMessage extends \Google\Model
{
  
  public const EVENT_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_NEW_PROFILE = 'NEW_PROFILE';
  
  public const EVENT_CHANGED_PROFILE = 'CHANGED_PROFILE';
  
  public const EVENT_SCORE_INCREASED = 'SCORE_INCREASED';
  
  public const EVENT_ERROR_CHANGED = 'ERROR_CHANGED';
  
  public $event;
  protected $fileStoreProfileType = GooglePrivacyDlpV2FileStoreDataProfile::class;
  protected $fileStoreProfileDataType = '';
  protected $profileType = GooglePrivacyDlpV2TableDataProfile::class;
  protected $profileDataType = '';

  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setFileStoreProfile(GooglePrivacyDlpV2FileStoreDataProfile $fileStoreProfile)
  {
    $this->fileStoreProfile = $fileStoreProfile;
  }
  
  public function getFileStoreProfile()
  {
    return $this->fileStoreProfile;
  }
  
  public function setProfile(GooglePrivacyDlpV2TableDataProfile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
}


class_alias(GooglePrivacyDlpV2DataProfilePubSubMessage::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfilePubSubMessage');
