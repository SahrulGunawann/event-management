<?php


namespace Google\Service\CloudSearch;

class QuotedMessageMetadata extends \Google\Collection
{
  protected $collection_key = 'uploadMetadata';
  protected $annotationsType = Annotation::class;
  protected $annotationsDataType = 'array';
  protected $appProfileType = AppsDynamiteSharedAppProfile::class;
  protected $appProfileDataType = '';
  
  public $botAttachmentState;
  
  public $createTimeMicros;
  protected $creatorIdType = UserId::class;
  protected $creatorIdDataType = '';
  
  public $lastEditTimeMicros;
  
  public $lastUpdateTimeWhenQuotedMicros;
  protected $messageIdType = MessageId::class;
  protected $messageIdDataType = '';
  
  public $messageState;
  protected $retentionSettingsType = AppsDynamiteSharedRetentionSettings::class;
  protected $retentionSettingsDataType = '';
  
  public $textBody;
  protected $updaterIdType = UserId::class;
  protected $updaterIdDataType = '';
  protected $uploadMetadataType = UploadMetadata::class;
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
  
  public function setCreateTimeMicros($createTimeMicros)
  {
    $this->createTimeMicros = $createTimeMicros;
  }
  
  public function getCreateTimeMicros()
  {
    return $this->createTimeMicros;
  }
  
  public function setCreatorId(UserId $creatorId)
  {
    $this->creatorId = $creatorId;
  }
  
  public function getCreatorId()
  {
    return $this->creatorId;
  }
  
  public function setLastEditTimeMicros($lastEditTimeMicros)
  {
    $this->lastEditTimeMicros = $lastEditTimeMicros;
  }
  
  public function getLastEditTimeMicros()
  {
    return $this->lastEditTimeMicros;
  }
  
  public function setLastUpdateTimeWhenQuotedMicros($lastUpdateTimeWhenQuotedMicros)
  {
    $this->lastUpdateTimeWhenQuotedMicros = $lastUpdateTimeWhenQuotedMicros;
  }
  
  public function getLastUpdateTimeWhenQuotedMicros()
  {
    return $this->lastUpdateTimeWhenQuotedMicros;
  }
  
  public function setMessageId(MessageId $messageId)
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
  
  public function setUpdaterId(UserId $updaterId)
  {
    $this->updaterId = $updaterId;
  }
  
  public function getUpdaterId()
  {
    return $this->updaterId;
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


class_alias(QuotedMessageMetadata::class, 'Google_Service_CloudSearch_QuotedMessageMetadata');
