<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessage extends \Google\Collection
{
  protected $collection_key = 'uploadMetadata';
  protected $annotationsType = AppsDynamiteAnnotation::class;
  protected $annotationsDataType = 'array';
  protected $appProfileType = AppsDynamiteSharedAppProfile::class;
  protected $appProfileDataType = '';
  protected $attachmentsType = AppsDynamiteAttachment::class;
  protected $attachmentsDataType = 'array';
  protected $attributesType = AppsDynamiteMessageAttributes::class;
  protected $attributesDataType = '';
  protected $botResponsesType = AppsDynamiteBotResponse::class;
  protected $botResponsesDataType = 'array';
  protected $communalLabelsType = AppsDynamiteBackendLabelsCommunalLabelTag::class;
  protected $communalLabelsDataType = 'array';
  protected $contentReportSummaryType = AppsDynamiteMessageContentReportSummary::class;
  protected $contentReportSummaryDataType = '';
  
  public $createTime;
  protected $creatorIdType = AppsDynamiteUserId::class;
  protected $creatorIdDataType = '';
  
  public $deletableBy;
  
  public $deleteTime;
  
  public $deleteTimeForRequester;
  
  public $deletedByVault;
  
  public $dlpScanOutcome;
  protected $dlpScanSummaryType = AppsDynamiteBackendDlpScanSummary::class;
  protected $dlpScanSummaryDataType = '';
  
  public $editableBy;
  
  public $fallbackText;
  protected $idType = AppsDynamiteMessageId::class;
  protected $idDataType = '';
  
  public $isInlineReply;
  
  public $lastEditTime;
  
  public $lastUpdateTime;
  
  public $localId;
  protected $messageIntegrationPayloadType = AppsDynamiteSharedMessageIntegrationPayload::class;
  protected $messageIntegrationPayloadDataType = '';
  
  public $messageOrigin;
  
  public $messageState;
  protected $originAppSuggestionsType = AppsDynamiteSharedOriginAppSuggestion::class;
  protected $originAppSuggestionsDataType = 'array';
  protected $personalLabelsType = AppsDynamiteBackendLabelsPersonalLabelTag::class;
  protected $personalLabelsDataType = 'array';
  protected $privateMessageInfosType = AppsDynamitePrivateMessageInfo::class;
  protected $privateMessageInfosDataType = 'array';
  protected $privateMessageViewerType = AppsDynamiteUserId::class;
  protected $privateMessageViewerDataType = '';
  protected $propsType = AppsDynamiteMessageProps::class;
  protected $propsDataType = '';
  
  public $quotedByState;
  protected $quotedMessageMetadataType = AppsDynamiteQuotedMessageMetadata::class;
  protected $quotedMessageMetadataDataType = '';
  protected $reactionsType = AppsDynamiteSharedReaction::class;
  protected $reactionsDataType = 'array';
  protected $reportsType = AppsDynamiteContentReport::class;
  protected $reportsDataType = 'array';
  protected $retentionSettingsType = AppsDynamiteSharedRetentionSettings::class;
  protected $retentionSettingsDataType = '';
  
  public $secondaryMessageKey;
  
  public $textBody;
  protected $tombstoneMetadataType = AppsDynamiteTombstoneMetadata::class;
  protected $tombstoneMetadataDataType = '';
  protected $updaterIdType = AppsDynamiteUserId::class;
  protected $updaterIdDataType = '';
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
  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setAttributes(AppsDynamiteMessageAttributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setBotResponses($botResponses)
  {
    $this->botResponses = $botResponses;
  }
  
  public function getBotResponses()
  {
    return $this->botResponses;
  }
  
  public function setCommunalLabels($communalLabels)
  {
    $this->communalLabels = $communalLabels;
  }
  
  public function getCommunalLabels()
  {
    return $this->communalLabels;
  }
  
  public function setContentReportSummary(AppsDynamiteMessageContentReportSummary $contentReportSummary)
  {
    $this->contentReportSummary = $contentReportSummary;
  }
  
  public function getContentReportSummary()
  {
    return $this->contentReportSummary;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorId(AppsDynamiteUserId $creatorId)
  {
    $this->creatorId = $creatorId;
  }
  
  public function getCreatorId()
  {
    return $this->creatorId;
  }
  
  public function setDeletableBy($deletableBy)
  {
    $this->deletableBy = $deletableBy;
  }
  
  public function getDeletableBy()
  {
    return $this->deletableBy;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDeleteTimeForRequester($deleteTimeForRequester)
  {
    $this->deleteTimeForRequester = $deleteTimeForRequester;
  }
  
  public function getDeleteTimeForRequester()
  {
    return $this->deleteTimeForRequester;
  }
  
  public function setDeletedByVault($deletedByVault)
  {
    $this->deletedByVault = $deletedByVault;
  }
  
  public function getDeletedByVault()
  {
    return $this->deletedByVault;
  }
  
  public function setDlpScanOutcome($dlpScanOutcome)
  {
    $this->dlpScanOutcome = $dlpScanOutcome;
  }
  
  public function getDlpScanOutcome()
  {
    return $this->dlpScanOutcome;
  }
  
  public function setDlpScanSummary(AppsDynamiteBackendDlpScanSummary $dlpScanSummary)
  {
    $this->dlpScanSummary = $dlpScanSummary;
  }
  
  public function getDlpScanSummary()
  {
    return $this->dlpScanSummary;
  }
  
  public function setEditableBy($editableBy)
  {
    $this->editableBy = $editableBy;
  }
  
  public function getEditableBy()
  {
    return $this->editableBy;
  }
  
  public function setFallbackText($fallbackText)
  {
    $this->fallbackText = $fallbackText;
  }
  
  public function getFallbackText()
  {
    return $this->fallbackText;
  }
  
  public function setId(AppsDynamiteMessageId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsInlineReply($isInlineReply)
  {
    $this->isInlineReply = $isInlineReply;
  }
  
  public function getIsInlineReply()
  {
    return $this->isInlineReply;
  }
  
  public function setLastEditTime($lastEditTime)
  {
    $this->lastEditTime = $lastEditTime;
  }
  
  public function getLastEditTime()
  {
    return $this->lastEditTime;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setLocalId($localId)
  {
    $this->localId = $localId;
  }
  
  public function getLocalId()
  {
    return $this->localId;
  }
  
  public function setMessageIntegrationPayload(AppsDynamiteSharedMessageIntegrationPayload $messageIntegrationPayload)
  {
    $this->messageIntegrationPayload = $messageIntegrationPayload;
  }
  
  public function getMessageIntegrationPayload()
  {
    return $this->messageIntegrationPayload;
  }
  
  public function setMessageOrigin($messageOrigin)
  {
    $this->messageOrigin = $messageOrigin;
  }
  
  public function getMessageOrigin()
  {
    return $this->messageOrigin;
  }
  
  public function setMessageState($messageState)
  {
    $this->messageState = $messageState;
  }
  
  public function getMessageState()
  {
    return $this->messageState;
  }
  
  public function setOriginAppSuggestions($originAppSuggestions)
  {
    $this->originAppSuggestions = $originAppSuggestions;
  }
  
  public function getOriginAppSuggestions()
  {
    return $this->originAppSuggestions;
  }
  
  public function setPersonalLabels($personalLabels)
  {
    $this->personalLabels = $personalLabels;
  }
  
  public function getPersonalLabels()
  {
    return $this->personalLabels;
  }
  
  public function setPrivateMessageInfos($privateMessageInfos)
  {
    $this->privateMessageInfos = $privateMessageInfos;
  }
  
  public function getPrivateMessageInfos()
  {
    return $this->privateMessageInfos;
  }
  
  public function setPrivateMessageViewer(AppsDynamiteUserId $privateMessageViewer)
  {
    $this->privateMessageViewer = $privateMessageViewer;
  }
  
  public function getPrivateMessageViewer()
  {
    return $this->privateMessageViewer;
  }
  
  public function setProps(AppsDynamiteMessageProps $props)
  {
    $this->props = $props;
  }
  
  public function getProps()
  {
    return $this->props;
  }
  
  public function setQuotedByState($quotedByState)
  {
    $this->quotedByState = $quotedByState;
  }
  
  public function getQuotedByState()
  {
    return $this->quotedByState;
  }
  
  public function setQuotedMessageMetadata(AppsDynamiteQuotedMessageMetadata $quotedMessageMetadata)
  {
    $this->quotedMessageMetadata = $quotedMessageMetadata;
  }
  
  public function getQuotedMessageMetadata()
  {
    return $this->quotedMessageMetadata;
  }
  
  public function setReactions($reactions)
  {
    $this->reactions = $reactions;
  }
  
  public function getReactions()
  {
    return $this->reactions;
  }
  
  public function setReports($reports)
  {
    $this->reports = $reports;
  }
  
  public function getReports()
  {
    return $this->reports;
  }
  
  public function setRetentionSettings(AppsDynamiteSharedRetentionSettings $retentionSettings)
  {
    $this->retentionSettings = $retentionSettings;
  }
  
  public function getRetentionSettings()
  {
    return $this->retentionSettings;
  }
  
  public function setSecondaryMessageKey($secondaryMessageKey)
  {
    $this->secondaryMessageKey = $secondaryMessageKey;
  }
  
  public function getSecondaryMessageKey()
  {
    return $this->secondaryMessageKey;
  }
  
  public function setTextBody($textBody)
  {
    $this->textBody = $textBody;
  }
  
  public function getTextBody()
  {
    return $this->textBody;
  }
  
  public function setTombstoneMetadata(AppsDynamiteTombstoneMetadata $tombstoneMetadata)
  {
    $this->tombstoneMetadata = $tombstoneMetadata;
  }
  
  public function getTombstoneMetadata()
  {
    return $this->tombstoneMetadata;
  }
  
  public function setUpdaterId(AppsDynamiteUserId $updaterId)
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


class_alias(AppsDynamiteMessage::class, 'Google_Service_CloudSearch_AppsDynamiteMessage');
