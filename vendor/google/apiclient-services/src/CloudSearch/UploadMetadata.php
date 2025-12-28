<?php


namespace Google\Service\CloudSearch;

class UploadMetadata extends \Google\Model
{
  
  public $attachmentToken;
  protected $backendUploadMetadataType = AppsDynamiteSharedBackendUploadMetadata::class;
  protected $backendUploadMetadataDataType = '';
  protected $clonedAuthorizedItemIdType = AuthorizedItemId::class;
  protected $clonedAuthorizedItemIdDataType = '';
  
  public $clonedDriveAction;
  
  public $clonedDriveId;
  
  public $contentName;
  
  public $contentType;
  protected $dlpMetricsMetadataType = AppsDynamiteSharedDlpMetricsMetadata::class;
  protected $dlpMetricsMetadataDataType = '';
  protected $internalOnlyComponentSearchInfoType = AppsDynamiteSharedMessageComponentSearchInfo::class;
  protected $internalOnlyComponentSearchInfoDataType = '';
  
  public $latestVirusScanTimestamp;
  
  public $localId;
  protected $originalDimensionType = AppsDynamiteSharedDimension::class;
  protected $originalDimensionDataType = '';
  protected $videoReferenceType = AppsDynamiteSharedVideoReference::class;
  protected $videoReferenceDataType = '';
  
  public $virusScanResult;

  
  public function setAttachmentToken($attachmentToken)
  {
    $this->attachmentToken = $attachmentToken;
  }
  
  public function getAttachmentToken()
  {
    return $this->attachmentToken;
  }
  
  public function setBackendUploadMetadata(AppsDynamiteSharedBackendUploadMetadata $backendUploadMetadata)
  {
    $this->backendUploadMetadata = $backendUploadMetadata;
  }
  
  public function getBackendUploadMetadata()
  {
    return $this->backendUploadMetadata;
  }
  
  public function setClonedAuthorizedItemId(AuthorizedItemId $clonedAuthorizedItemId)
  {
    $this->clonedAuthorizedItemId = $clonedAuthorizedItemId;
  }
  
  public function getClonedAuthorizedItemId()
  {
    return $this->clonedAuthorizedItemId;
  }
  
  public function setClonedDriveAction($clonedDriveAction)
  {
    $this->clonedDriveAction = $clonedDriveAction;
  }
  
  public function getClonedDriveAction()
  {
    return $this->clonedDriveAction;
  }
  
  public function setClonedDriveId($clonedDriveId)
  {
    $this->clonedDriveId = $clonedDriveId;
  }
  
  public function getClonedDriveId()
  {
    return $this->clonedDriveId;
  }
  
  public function setContentName($contentName)
  {
    $this->contentName = $contentName;
  }
  
  public function getContentName()
  {
    return $this->contentName;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setDlpMetricsMetadata(AppsDynamiteSharedDlpMetricsMetadata $dlpMetricsMetadata)
  {
    $this->dlpMetricsMetadata = $dlpMetricsMetadata;
  }
  
  public function getDlpMetricsMetadata()
  {
    return $this->dlpMetricsMetadata;
  }
  
  public function setInternalOnlyComponentSearchInfo(AppsDynamiteSharedMessageComponentSearchInfo $internalOnlyComponentSearchInfo)
  {
    $this->internalOnlyComponentSearchInfo = $internalOnlyComponentSearchInfo;
  }
  
  public function getInternalOnlyComponentSearchInfo()
  {
    return $this->internalOnlyComponentSearchInfo;
  }
  
  public function setLatestVirusScanTimestamp($latestVirusScanTimestamp)
  {
    $this->latestVirusScanTimestamp = $latestVirusScanTimestamp;
  }
  
  public function getLatestVirusScanTimestamp()
  {
    return $this->latestVirusScanTimestamp;
  }
  
  public function setLocalId($localId)
  {
    $this->localId = $localId;
  }
  
  public function getLocalId()
  {
    return $this->localId;
  }
  
  public function setOriginalDimension(AppsDynamiteSharedDimension $originalDimension)
  {
    $this->originalDimension = $originalDimension;
  }
  
  public function getOriginalDimension()
  {
    return $this->originalDimension;
  }
  
  public function setVideoReference(AppsDynamiteSharedVideoReference $videoReference)
  {
    $this->videoReference = $videoReference;
  }
  
  public function getVideoReference()
  {
    return $this->videoReference;
  }
  
  public function setVirusScanResult($virusScanResult)
  {
    $this->virusScanResult = $virusScanResult;
  }
  
  public function getVirusScanResult()
  {
    return $this->virusScanResult;
  }
}


class_alias(UploadMetadata::class, 'Google_Service_CloudSearch_UploadMetadata');
