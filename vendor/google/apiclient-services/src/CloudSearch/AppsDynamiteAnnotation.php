<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteAnnotation extends \Google\Model
{
  protected $babelPlaceholderMetadataType = AppsDynamiteBabelPlaceholderMetadata::class;
  protected $babelPlaceholderMetadataDataType = '';
  protected $cardCapabilityMetadataType = AppsDynamiteCardCapabilityMetadata::class;
  protected $cardCapabilityMetadataDataType = '';
  
  public $chipRenderType;
  protected $consentedAppUnfurlMetadataType = AppsDynamiteConsentedAppUnfurlMetadata::class;
  protected $consentedAppUnfurlMetadataDataType = '';
  protected $customEmojiMetadataType = AppsDynamiteCustomEmojiMetadata::class;
  protected $customEmojiMetadataDataType = '';
  protected $dataLossPreventionMetadataType = AppsDynamiteDataLossPreventionMetadata::class;
  protected $dataLossPreventionMetadataDataType = '';
  protected $driveMetadataType = AppsDynamiteDriveMetadata::class;
  protected $driveMetadataDataType = '';
  protected $formatMetadataType = AppsDynamiteFormatMetadata::class;
  protected $formatMetadataDataType = '';
  protected $groupRetentionSettingsUpdatedType = AppsDynamiteGroupRetentionSettingsUpdatedMetaData::class;
  protected $groupRetentionSettingsUpdatedDataType = '';
  protected $gsuiteIntegrationMetadataType = AppsDynamiteGsuiteIntegrationMetadata::class;
  protected $gsuiteIntegrationMetadataDataType = '';
  protected $incomingWebhookChangedMetadataType = AppsDynamiteIncomingWebhookChangedMetadata::class;
  protected $incomingWebhookChangedMetadataDataType = '';
  protected $integrationConfigUpdatedType = AppsDynamiteIntegrationConfigUpdatedMetadata::class;
  protected $integrationConfigUpdatedDataType = '';
  
  public $length;
  
  public $localId;
  protected $membershipChangedType = AppsDynamiteMembershipChangedMetadata::class;
  protected $membershipChangedDataType = '';
  protected $readReceiptsSettingsMetadataType = AppsDynamiteReadReceiptsSettingsUpdatedMetadata::class;
  protected $readReceiptsSettingsMetadataDataType = '';
  protected $requiredMessageFeaturesMetadataType = AppsDynamiteRequiredMessageFeaturesMetadata::class;
  protected $requiredMessageFeaturesMetadataDataType = '';
  protected $roomUpdatedType = AppsDynamiteRoomUpdatedMetadata::class;
  protected $roomUpdatedDataType = '';
  
  public $serverInvalidated;
  protected $slashCommandMetadataType = AppsDynamiteSlashCommandMetadata::class;
  protected $slashCommandMetadataDataType = '';
  
  public $startIndex;
  
  public $type;
  
  public $uniqueId;
  protected $uploadMetadataType = AppsDynamiteUploadMetadata::class;
  protected $uploadMetadataDataType = '';
  protected $urlMetadataType = AppsDynamiteUrlMetadata::class;
  protected $urlMetadataDataType = '';
  protected $userMentionMetadataType = AppsDynamiteUserMentionMetadata::class;
  protected $userMentionMetadataDataType = '';
  protected $videoCallMetadataType = AppsDynamiteVideoCallMetadata::class;
  protected $videoCallMetadataDataType = '';
  protected $youtubeMetadataType = AppsDynamiteYoutubeMetadata::class;
  protected $youtubeMetadataDataType = '';

  
  public function setBabelPlaceholderMetadata(AppsDynamiteBabelPlaceholderMetadata $babelPlaceholderMetadata)
  {
    $this->babelPlaceholderMetadata = $babelPlaceholderMetadata;
  }
  
  public function getBabelPlaceholderMetadata()
  {
    return $this->babelPlaceholderMetadata;
  }
  
  public function setCardCapabilityMetadata(AppsDynamiteCardCapabilityMetadata $cardCapabilityMetadata)
  {
    $this->cardCapabilityMetadata = $cardCapabilityMetadata;
  }
  
  public function getCardCapabilityMetadata()
  {
    return $this->cardCapabilityMetadata;
  }
  
  public function setChipRenderType($chipRenderType)
  {
    $this->chipRenderType = $chipRenderType;
  }
  
  public function getChipRenderType()
  {
    return $this->chipRenderType;
  }
  
  public function setConsentedAppUnfurlMetadata(AppsDynamiteConsentedAppUnfurlMetadata $consentedAppUnfurlMetadata)
  {
    $this->consentedAppUnfurlMetadata = $consentedAppUnfurlMetadata;
  }
  
  public function getConsentedAppUnfurlMetadata()
  {
    return $this->consentedAppUnfurlMetadata;
  }
  
  public function setCustomEmojiMetadata(AppsDynamiteCustomEmojiMetadata $customEmojiMetadata)
  {
    $this->customEmojiMetadata = $customEmojiMetadata;
  }
  
  public function getCustomEmojiMetadata()
  {
    return $this->customEmojiMetadata;
  }
  
  public function setDataLossPreventionMetadata(AppsDynamiteDataLossPreventionMetadata $dataLossPreventionMetadata)
  {
    $this->dataLossPreventionMetadata = $dataLossPreventionMetadata;
  }
  
  public function getDataLossPreventionMetadata()
  {
    return $this->dataLossPreventionMetadata;
  }
  
  public function setDriveMetadata(AppsDynamiteDriveMetadata $driveMetadata)
  {
    $this->driveMetadata = $driveMetadata;
  }
  
  public function getDriveMetadata()
  {
    return $this->driveMetadata;
  }
  
  public function setFormatMetadata(AppsDynamiteFormatMetadata $formatMetadata)
  {
    $this->formatMetadata = $formatMetadata;
  }
  
  public function getFormatMetadata()
  {
    return $this->formatMetadata;
  }
  
  public function setGroupRetentionSettingsUpdated(AppsDynamiteGroupRetentionSettingsUpdatedMetaData $groupRetentionSettingsUpdated)
  {
    $this->groupRetentionSettingsUpdated = $groupRetentionSettingsUpdated;
  }
  
  public function getGroupRetentionSettingsUpdated()
  {
    return $this->groupRetentionSettingsUpdated;
  }
  
  public function setGsuiteIntegrationMetadata(AppsDynamiteGsuiteIntegrationMetadata $gsuiteIntegrationMetadata)
  {
    $this->gsuiteIntegrationMetadata = $gsuiteIntegrationMetadata;
  }
  
  public function getGsuiteIntegrationMetadata()
  {
    return $this->gsuiteIntegrationMetadata;
  }
  
  public function setIncomingWebhookChangedMetadata(AppsDynamiteIncomingWebhookChangedMetadata $incomingWebhookChangedMetadata)
  {
    $this->incomingWebhookChangedMetadata = $incomingWebhookChangedMetadata;
  }
  
  public function getIncomingWebhookChangedMetadata()
  {
    return $this->incomingWebhookChangedMetadata;
  }
  
  public function setIntegrationConfigUpdated(AppsDynamiteIntegrationConfigUpdatedMetadata $integrationConfigUpdated)
  {
    $this->integrationConfigUpdated = $integrationConfigUpdated;
  }
  
  public function getIntegrationConfigUpdated()
  {
    return $this->integrationConfigUpdated;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setLocalId($localId)
  {
    $this->localId = $localId;
  }
  
  public function getLocalId()
  {
    return $this->localId;
  }
  
  public function setMembershipChanged(AppsDynamiteMembershipChangedMetadata $membershipChanged)
  {
    $this->membershipChanged = $membershipChanged;
  }
  
  public function getMembershipChanged()
  {
    return $this->membershipChanged;
  }
  
  public function setReadReceiptsSettingsMetadata(AppsDynamiteReadReceiptsSettingsUpdatedMetadata $readReceiptsSettingsMetadata)
  {
    $this->readReceiptsSettingsMetadata = $readReceiptsSettingsMetadata;
  }
  
  public function getReadReceiptsSettingsMetadata()
  {
    return $this->readReceiptsSettingsMetadata;
  }
  
  public function setRequiredMessageFeaturesMetadata(AppsDynamiteRequiredMessageFeaturesMetadata $requiredMessageFeaturesMetadata)
  {
    $this->requiredMessageFeaturesMetadata = $requiredMessageFeaturesMetadata;
  }
  
  public function getRequiredMessageFeaturesMetadata()
  {
    return $this->requiredMessageFeaturesMetadata;
  }
  
  public function setRoomUpdated(AppsDynamiteRoomUpdatedMetadata $roomUpdated)
  {
    $this->roomUpdated = $roomUpdated;
  }
  
  public function getRoomUpdated()
  {
    return $this->roomUpdated;
  }
  
  public function setServerInvalidated($serverInvalidated)
  {
    $this->serverInvalidated = $serverInvalidated;
  }
  
  public function getServerInvalidated()
  {
    return $this->serverInvalidated;
  }
  
  public function setSlashCommandMetadata(AppsDynamiteSlashCommandMetadata $slashCommandMetadata)
  {
    $this->slashCommandMetadata = $slashCommandMetadata;
  }
  
  public function getSlashCommandMetadata()
  {
    return $this->slashCommandMetadata;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
  }
  
  public function setUploadMetadata(AppsDynamiteUploadMetadata $uploadMetadata)
  {
    $this->uploadMetadata = $uploadMetadata;
  }
  
  public function getUploadMetadata()
  {
    return $this->uploadMetadata;
  }
  
  public function setUrlMetadata(AppsDynamiteUrlMetadata $urlMetadata)
  {
    $this->urlMetadata = $urlMetadata;
  }
  
  public function getUrlMetadata()
  {
    return $this->urlMetadata;
  }
  
  public function setUserMentionMetadata(AppsDynamiteUserMentionMetadata $userMentionMetadata)
  {
    $this->userMentionMetadata = $userMentionMetadata;
  }
  
  public function getUserMentionMetadata()
  {
    return $this->userMentionMetadata;
  }
  
  public function setVideoCallMetadata(AppsDynamiteVideoCallMetadata $videoCallMetadata)
  {
    $this->videoCallMetadata = $videoCallMetadata;
  }
  
  public function getVideoCallMetadata()
  {
    return $this->videoCallMetadata;
  }
  
  public function setYoutubeMetadata(AppsDynamiteYoutubeMetadata $youtubeMetadata)
  {
    $this->youtubeMetadata = $youtubeMetadata;
  }
  
  public function getYoutubeMetadata()
  {
    return $this->youtubeMetadata;
  }
}


class_alias(AppsDynamiteAnnotation::class, 'Google_Service_CloudSearch_AppsDynamiteAnnotation');
