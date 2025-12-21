<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedBackendUploadMetadata extends \Google\Collection
{
  protected $collection_key = 'experiment';
  
  public $blobPath;
  
  public $contentName;
  
  public $contentSize;
  
  public $contentType;
  
  public $dlpScanOutcome;
  protected $dlpScanSummaryType = DlpScanSummary::class;
  protected $dlpScanSummaryDataType = '';
  
  public $experiment;
  protected $groupIdType = GroupId::class;
  protected $groupIdDataType = '';
  
  public $isClientSideTranscodedVideo;
  protected $migratedFromHangoutsMetadataType = AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadata::class;
  protected $migratedFromHangoutsMetadataDataType = '';
  protected $originalDimensionType = AppsDynamiteSharedDimension::class;
  protected $originalDimensionDataType = '';
  protected $quoteReplyMessageIdType = MessageId::class;
  protected $quoteReplyMessageIdDataType = '';
  
  public $sha256;
  
  public $uploadIp;
  
  public $uploadTimestampUsec;
  
  public $videoId;
  
  public $videoThumbnailBlobId;
  
  public $virusScanResult;

  
  public function setBlobPath($blobPath)
  {
    $this->blobPath = $blobPath;
  }
  
  public function getBlobPath()
  {
    return $this->blobPath;
  }
  
  public function setContentName($contentName)
  {
    $this->contentName = $contentName;
  }
  
  public function getContentName()
  {
    return $this->contentName;
  }
  
  public function setContentSize($contentSize)
  {
    $this->contentSize = $contentSize;
  }
  
  public function getContentSize()
  {
    return $this->contentSize;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setDlpScanOutcome($dlpScanOutcome)
  {
    $this->dlpScanOutcome = $dlpScanOutcome;
  }
  
  public function getDlpScanOutcome()
  {
    return $this->dlpScanOutcome;
  }
  
  public function setDlpScanSummary(DlpScanSummary $dlpScanSummary)
  {
    $this->dlpScanSummary = $dlpScanSummary;
  }
  
  public function getDlpScanSummary()
  {
    return $this->dlpScanSummary;
  }
  
  public function setExperiment($experiment)
  {
    $this->experiment = $experiment;
  }
  
  public function getExperiment()
  {
    return $this->experiment;
  }
  
  public function setGroupId(GroupId $groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setIsClientSideTranscodedVideo($isClientSideTranscodedVideo)
  {
    $this->isClientSideTranscodedVideo = $isClientSideTranscodedVideo;
  }
  
  public function getIsClientSideTranscodedVideo()
  {
    return $this->isClientSideTranscodedVideo;
  }
  
  public function setMigratedFromHangoutsMetadata(AppsDynamiteSharedBackendUploadMetadataMigratedFromHangoutsMetadata $migratedFromHangoutsMetadata)
  {
    $this->migratedFromHangoutsMetadata = $migratedFromHangoutsMetadata;
  }
  
  public function getMigratedFromHangoutsMetadata()
  {
    return $this->migratedFromHangoutsMetadata;
  }
  
  public function setOriginalDimension(AppsDynamiteSharedDimension $originalDimension)
  {
    $this->originalDimension = $originalDimension;
  }
  
  public function getOriginalDimension()
  {
    return $this->originalDimension;
  }
  
  public function setQuoteReplyMessageId(MessageId $quoteReplyMessageId)
  {
    $this->quoteReplyMessageId = $quoteReplyMessageId;
  }
  
  public function getQuoteReplyMessageId()
  {
    return $this->quoteReplyMessageId;
  }
  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
  }
  
  public function setUploadIp($uploadIp)
  {
    $this->uploadIp = $uploadIp;
  }
  
  public function getUploadIp()
  {
    return $this->uploadIp;
  }
  
  public function setUploadTimestampUsec($uploadTimestampUsec)
  {
    $this->uploadTimestampUsec = $uploadTimestampUsec;
  }
  
  public function getUploadTimestampUsec()
  {
    return $this->uploadTimestampUsec;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
  
  public function setVideoThumbnailBlobId($videoThumbnailBlobId)
  {
    $this->videoThumbnailBlobId = $videoThumbnailBlobId;
  }
  
  public function getVideoThumbnailBlobId()
  {
    return $this->videoThumbnailBlobId;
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


class_alias(AppsDynamiteSharedBackendUploadMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSharedBackendUploadMetadata');
