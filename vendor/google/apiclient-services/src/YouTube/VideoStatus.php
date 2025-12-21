<?php


namespace Google\Service\YouTube;

class VideoStatus extends \Google\Model
{
  
  public const FAILURE_REASON_conversion = 'conversion';
  
  public const FAILURE_REASON_invalidFile = 'invalidFile';
  
  public const FAILURE_REASON_emptyFile = 'emptyFile';
  
  public const FAILURE_REASON_tooSmall = 'tooSmall';
  
  public const FAILURE_REASON_codec = 'codec';
  
  public const FAILURE_REASON_uploadAborted = 'uploadAborted';
  public const LICENSE_youtube = 'youtube';
  public const LICENSE_creativeCommon = 'creativeCommon';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  
  public const REJECTION_REASON_copyright = 'copyright';
  
  public const REJECTION_REASON_inappropriate = 'inappropriate';
  
  public const REJECTION_REASON_duplicate = 'duplicate';
  
  public const REJECTION_REASON_termsOfUse = 'termsOfUse';
  
  public const REJECTION_REASON_uploaderAccountSuspended = 'uploaderAccountSuspended';
  
  public const REJECTION_REASON_length = 'length';
  
  public const REJECTION_REASON_claim = 'claim';
  
  public const REJECTION_REASON_uploaderAccountClosed = 'uploaderAccountClosed';
  
  public const REJECTION_REASON_trademark = 'trademark';
  
  public const REJECTION_REASON_legal = 'legal';
  
  public const UPLOAD_STATUS_uploaded = 'uploaded';
  
  public const UPLOAD_STATUS_processed = 'processed';
  
  public const UPLOAD_STATUS_failed = 'failed';
  
  public const UPLOAD_STATUS_rejected = 'rejected';
  
  public const UPLOAD_STATUS_deleted = 'deleted';
  
  public $containsSyntheticMedia;
  
  public $embeddable;
  
  public $failureReason;
  
  public $license;
  
  public $madeForKids;
  
  public $privacyStatus;
  
  public $publicStatsViewable;
  
  public $publishAt;
  
  public $rejectionReason;
  
  public $selfDeclaredMadeForKids;
  
  public $uploadStatus;

  
  public function setContainsSyntheticMedia($containsSyntheticMedia)
  {
    $this->containsSyntheticMedia = $containsSyntheticMedia;
  }
  
  public function getContainsSyntheticMedia()
  {
    return $this->containsSyntheticMedia;
  }
  
  public function setEmbeddable($embeddable)
  {
    $this->embeddable = $embeddable;
  }
  
  public function getEmbeddable()
  {
    return $this->embeddable;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setMadeForKids($madeForKids)
  {
    $this->madeForKids = $madeForKids;
  }
  
  public function getMadeForKids()
  {
    return $this->madeForKids;
  }
  
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
  
  public function setPublicStatsViewable($publicStatsViewable)
  {
    $this->publicStatsViewable = $publicStatsViewable;
  }
  
  public function getPublicStatsViewable()
  {
    return $this->publicStatsViewable;
  }
  
  public function setPublishAt($publishAt)
  {
    $this->publishAt = $publishAt;
  }
  
  public function getPublishAt()
  {
    return $this->publishAt;
  }
  
  public function setRejectionReason($rejectionReason)
  {
    $this->rejectionReason = $rejectionReason;
  }
  
  public function getRejectionReason()
  {
    return $this->rejectionReason;
  }
  
  public function setSelfDeclaredMadeForKids($selfDeclaredMadeForKids)
  {
    $this->selfDeclaredMadeForKids = $selfDeclaredMadeForKids;
  }
  
  public function getSelfDeclaredMadeForKids()
  {
    return $this->selfDeclaredMadeForKids;
  }
  
  public function setUploadStatus($uploadStatus)
  {
    $this->uploadStatus = $uploadStatus;
  }
  
  public function getUploadStatus()
  {
    return $this->uploadStatus;
  }
}


class_alias(VideoStatus::class, 'Google_Service_YouTube_VideoStatus');
