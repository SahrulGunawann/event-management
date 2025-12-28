<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteQuotedMessageMetadata extends \Google\Collection
{
  protected $collection_key = 'uploadMetadata';
  protected $annotationsType = AppsDynamiteAnnotation::class;
  protected $annotationsDataType = 'array';
  protected $appProfileType = AppsDynamiteSharedAppProfile::class;
  protected $appProfileDataType = '';
  
  public $botAttachmentState;
  protected $creatorIdType = AppsDynamiteUserId::class;
  protected $creatorIdDataType = '';
  
  public $lastUpdateTimeWhenQuotedMicros;
  protected $messageIdType = AppsDynamiteMessageId::class;
  protected $messageIdDataType = '';
  
  public $messageState;
  protected $retentionSettingsType = AppsDynamiteSharedRetentionSettings::class;
  protected $retentionSettingsDataType = '';
  
  public $textBody;
  protected $uploadMetadataType = AppsDynamiteUploadMetadata::class;
  protected $uploadMetadataDataType = 'array';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAppProfile(AppsDynamiteSharedAppProfile $appProfile)
  {
    $this->appProfile = $appProfile;
  }
  
  public function getAppProfile()
  {
    return $this->appProfile;
  }
  
  public function setBotAttachmentState($botAttachmentState)
  {
    $this->botAttachmentState = $botAttachmentState;
  }
  
  public function getBotAttachmentState()
  {
    return $this->botAttachmentState;
  }
  
  public function setCreatorId(AppsDynamiteUserId $creatorId)
  {
    $this->creatorId = $creatorId;
  }
  
  public function getCreatorId()
  {
    return $this->creatorId;
  }
  
  public function setLastUpdateTimeWhenQuotedMicros($lastUpdateTimeWhenQuotedMicros)
  {
    $this->lastUpdateTimeWhenQuotedMicros = $lastUpdateTimeWhenQuotedMicros;
  }
  
  public function getLastUpdateTimeWhenQuotedMicros()
  {
    return $this->lastUpdateTimeWhenQuotedMicros;
  }
  
  public function setMessageId(AppsDynamiteMessageId $messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setMessageState($messageState)
  {
    $this->messageState = $messageState;
  }
  
  public function getMessageState()
  {
    return $this->messageState;
  }
  
  public function setRetentionSettings(AppsDynamiteSharedRetentionSettings $retentionSettings)
  {
    $this->retentionSettings = $retentionSettings;
  }
  
  public function getRetentionSettings()
  {
    return $this->retentionSettings;
  }
  
  public function setTextBody($textBody)
  {
    $this->textBody = $textBody;
  }
  
  public function getTextBody()
  {
    return $this->textBody;
  }
  
  public function setUploadMetadata($uploadMetadata)
  {
    $this->uploadMetadata = $uploadMetadata;
  }
  
  public function getUploadMetadata()
  {
    return $this->uploadMetadata;
  }
}


class_alias(AppsDynamiteQuotedMessageMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteQuotedMessageMetadata');
