<?php


namespace Google\Service\CloudSearch;

class Annotation extends \Google\Model
{
  protected $babelPlaceholderMetadataType = BabelPlaceholderMetadata::class;
  protected $babelPlaceholderMetadataDataType = '';
  protected $cardCapabilityMetadataType = CardCapabilityMetadata::class;
  protected $cardCapabilityMetadataDataType = '';
  
  public $chipRenderType;
  protected $componentSearchInfoType = AppsDynamiteSharedMessageComponentSearchInfo::class;
  protected $componentSearchInfoDataType = '';
  protected $consentedAppUnfurlMetadataType = ConsentedAppUnfurlMetadata::class;
  protected $consentedAppUnfurlMetadataDataType = '';
  protected $customEmojiMetadataType = CustomEmojiMetadata::class;
  protected $customEmojiMetadataDataType = '';
  protected $dataLossPreventionMetadataType = DataLossPreventionMetadata::class;
  protected $dataLossPreventionMetadataDataType = '';
  protected $driveMetadataType = DriveMetadata::class;
  protected $driveMetadataDataType = '';
  protected $formatMetadataType = FormatMetadata::class;
  protected $formatMetadataDataType = '';
  protected $groupRetentionSettingsUpdatedType = GroupRetentionSettingsUpdatedMetaData::class;
  protected $groupRetentionSettingsUpdatedDataType = '';
  protected $gsuiteIntegrationMetadataType = GsuiteIntegrationMetadata::class;
  protected $gsuiteIntegrationMetadataDataType = '';
  protected $incomingWebhookChangedMetadataType = IncomingWebhookChangedMetadata::class;
  protected $incomingWebhookChangedMetadataDataType = '';
  
  public $inlineRenderFormat;
  protected $integrationConfigUpdatedType = IntegrationConfigUpdatedMetadata::class;
  protected $integrationConfigUpdatedDataType = '';
  protected $interactionDataType = InteractionData::class;
  protected $interactionDataDataType = '';
  
  public $length;
  
  public $localId;
  protected $membershipChangedType = MembershipChangedMetadata::class;
  protected $membershipChangedDataType = '';
  protected $readReceiptsSettingsMetadataType = ReadReceiptsSettingsUpdatedMetadata::class;
  protected $readReceiptsSettingsMetadataDataType = '';
  protected $requiredMessageFeaturesMetadataType = RequiredMessageFeaturesMetadata::class;
  protected $requiredMessageFeaturesMetadataDataType = '';
  protected $roomUpdatedType = RoomUpdatedMetadata::class;
  protected $roomUpdatedDataType = '';
  
  public $serverInvalidated;
  protected $slashCommandMetadataType = SlashCommandMetadata::class;
  protected $slashCommandMetadataDataType = '';
  
  public $startIndex;
  
  public $type;
  
  public $uniqueId;
  protected $uploadMetadataType = UploadMetadata::class;
  protected $uploadMetadataDataType = '';
  protected $urlMetadataType = UrlMetadata::class;
  protected $urlMetadataDataType = '';
  protected $userMentionMetadataType = UserMentionMetadata::class;
  protected $userMentionMetadataDataType = '';
  protected $videoCallMetadataType = VideoCallMetadata::class;
  protected $videoCallMetadataDataType = '';
  protected $youtubeMetadataType = YoutubeMetadata::class;
  protected $youtubeMetadataDataType = '';

  
  public function setBabelPlaceholderMetadata(BabelPlaceholderMetadata $babelPlaceholderMetadata)
  {
    $this->babelPlaceholderMetadata = $babelPlaceholderMetadata;
  }
  
  public function getBabelPlaceholderMetadata()
  {
    return $this->babelPlaceholderMetadata;
  }
  
  public function setCardCapabilityMetadata(CardCapabilityMetadata $cardCapabilityMetadata)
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
  
  public function setComponentSearchInfo(AppsDynamiteSharedMessageComponentSearchInfo $componentSearchInfo)
  {
    $this->componentSearchInfo = $componentSearchInfo;
  }
  
  public function getComponentSearchInfo()
  {
    return $this->componentSearchInfo;
  }
  
  public function setConsentedAppUnfurlMetadata(ConsentedAppUnfurlMetadata $consentedAppUnfurlMetadata)
  {
    $this->consentedAppUnfurlMetadata = $consentedAppUnfurlMetadata;
  }
  
  public function getConsentedAppUnfurlMetadata()
  {
    return $this->consentedAppUnfurlMetadata;
  }
  
  public function setCustomEmojiMetadata(CustomEmojiMetadata $customEmojiMetadata)
  {
    $this->customEmojiMetadata = $customEmojiMetadata;
  }
  
  public function getCustomEmojiMetadata()
  {
    return $this->customEmojiMetadata;
  }
  
  public function setDataLossPreventionMetadata(DataLossPreventionMetadata $dataLossPreventionMetadata)
  {
    $this->dataLossPreventionMetadata = $dataLossPreventionMetadata;
  }
  
  public function getDataLossPreventionMetadata()
  {
    return $this->dataLossPreventionMetadata;
  }
  
  public function setDriveMetadata(DriveMetadata $driveMetadata)
  {
    $this->driveMetadata = $driveMetadata;
  }
  
  public function getDriveMetadata()
  {
    return $this->driveMetadata;
  }
  
  public function setFormatMetadata(FormatMetadata $formatMetadata)
  {
    $this->formatMetadata = $formatMetadata;
  }
  
  public function getFormatMetadata()
  {
    return $this->formatMetadata;
  }
  
  public function setGroupRetentionSettingsUpdated(GroupRetentionSettingsUpdatedMetaData $groupRetentionSettingsUpdated)
  {
    $this->groupRetentionSettingsUpdated = $groupRetentionSettingsUpdated;
  }
  
  public function getGroupRetentionSettingsUpdated()
  {
    return $this->groupRetentionSettingsUpdated;
  }
  
  public function setGsuiteIntegrationMetadata(GsuiteIntegrationMetadata $gsuiteIntegrationMetadata)
  {
    $this->gsuiteIntegrationMetadata = $gsuiteIntegrationMetadata;
  }
  
  public function getGsuiteIntegrationMetadata()
  {
    return $this->gsuiteIntegrationMetadata;
  }
  
  public function setIncomingWebhookChangedMetadata(IncomingWebhookChangedMetadata $incomingWebhookChangedMetadata)
  {
    $this->incomingWebhookChangedMetadata = $incomingWebhookChangedMetadata;
  }
  
  public function getIncomingWebhookChangedMetadata()
  {
    return $this->incomingWebhookChangedMetadata;
  }
  
  public function setInlineRenderFormat($inlineRenderFormat)
  {
    $this->inlineRenderFormat = $inlineRenderFormat;
  }
  
  public function getInlineRenderFormat()
  {
    return $this->inlineRenderFormat;
  }
  
  public function setIntegrationConfigUpdated(IntegrationConfigUpdatedMetadata $integrationConfigUpdated)
  {
    $this->integrationConfigUpdated = $integrationConfigUpdated;
  }
  
  public function getIntegrationConfigUpdated()
  {
    return $this->integrationConfigUpdated;
  }
  
  public function setInteractionData(InteractionData $interactionData)
  {
    $this->interactionData = $interactionData;
  }
  
  public function getInteractionData()
  {
    return $this->interactionData;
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
  
  public function setMembershipChanged(MembershipChangedMetadata $membershipChanged)
  {
    $this->membershipChanged = $membershipChanged;
  }
  
  public function getMembershipChanged()
  {
    return $this->membershipChanged;
  }
  
  public function setReadReceiptsSettingsMetadata(ReadReceiptsSettingsUpdatedMetadata $readReceiptsSettingsMetadata)
  {
    $this->readReceiptsSettingsMetadata = $readReceiptsSettingsMetadata;
  }
  
  public function getReadReceiptsSettingsMetadata()
  {
    return $this->readReceiptsSettingsMetadata;
  }
  
  public function setRequiredMessageFeaturesMetadata(RequiredMessageFeaturesMetadata $requiredMessageFeaturesMetadata)
  {
    $this->requiredMessageFeaturesMetadata = $requiredMessageFeaturesMetadata;
  }
  
  public function getRequiredMessageFeaturesMetadata()
  {
    return $this->requiredMessageFeaturesMetadata;
  }
  
  public function setRoomUpdated(RoomUpdatedMetadata $roomUpdated)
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
  
  public function setSlashCommandMetadata(SlashCommandMetadata $slashCommandMetadata)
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
  
  public function setUploadMetadata(UploadMetadata $uploadMetadata)
  {
    $this->uploadMetadata = $uploadMetadata;
  }
  
  public function getUploadMetadata()
  {
    return $this->uploadMetadata;
  }
  
  public function setUrlMetadata(UrlMetadata $urlMetadata)
  {
    $this->urlMetadata = $urlMetadata;
  }
  
  public function getUrlMetadata()
  {
    return $this->urlMetadata;
  }
  
  public function setUserMentionMetadata(UserMentionMetadata $userMentionMetadata)
  {
    $this->userMentionMetadata = $userMentionMetadata;
  }
  
  public function getUserMentionMetadata()
  {
    return $this->userMentionMetadata;
  }
  
  public function setVideoCallMetadata(VideoCallMetadata $videoCallMetadata)
  {
    $this->videoCallMetadata = $videoCallMetadata;
  }
  
  public function getVideoCallMetadata()
  {
    return $this->videoCallMetadata;
  }
  
  public function setYoutubeMetadata(YoutubeMetadata $youtubeMetadata)
  {
    $this->youtubeMetadata = $youtubeMetadata;
  }
  
  public function getYoutubeMetadata()
  {
    return $this->youtubeMetadata;
  }
}


class_alias(Annotation::class, 'Google_Service_CloudSearch_Annotation');
