<?php


namespace Google\Service\YouTube;

class CaptionSnippet extends \Google\Model
{
  public const AUDIO_TRACK_TYPE_unknown = 'unknown';
  public const AUDIO_TRACK_TYPE_primary = 'primary';
  public const AUDIO_TRACK_TYPE_commentary = 'commentary';
  public const AUDIO_TRACK_TYPE_descriptive = 'descriptive';
  public const FAILURE_REASON_unknownFormat = 'unknownFormat';
  public const FAILURE_REASON_unsupportedFormat = 'unsupportedFormat';
  public const FAILURE_REASON_processingFailed = 'processingFailed';
  public const STATUS_serving = 'serving';
  public const STATUS_syncing = 'syncing';
  public const STATUS_failed = 'failed';
  public const TRACK_KIND_standard = 'standard';
  public const TRACK_KIND_ASR = 'ASR';
  public const TRACK_KIND_forced = 'forced';
  
  public $audioTrackType;
  
  public $failureReason;
  
  public $isAutoSynced;
  
  public $isCC;
  
  public $isDraft;
  
  public $isEasyReader;
  
  public $isLarge;
  
  public $language;
  
  public $lastUpdated;
  
  public $name;
  
  public $status;
  
  public $trackKind;
  
  public $videoId;

  
  public function setAudioTrackType($audioTrackType)
  {
    $this->audioTrackType = $audioTrackType;
  }
  
  public function getAudioTrackType()
  {
    return $this->audioTrackType;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setIsAutoSynced($isAutoSynced)
  {
    $this->isAutoSynced = $isAutoSynced;
  }
  
  public function getIsAutoSynced()
  {
    return $this->isAutoSynced;
  }
  
  public function setIsCC($isCC)
  {
    $this->isCC = $isCC;
  }
  
  public function getIsCC()
  {
    return $this->isCC;
  }
  
  public function setIsDraft($isDraft)
  {
    $this->isDraft = $isDraft;
  }
  
  public function getIsDraft()
  {
    return $this->isDraft;
  }
  
  public function setIsEasyReader($isEasyReader)
  {
    $this->isEasyReader = $isEasyReader;
  }
  
  public function getIsEasyReader()
  {
    return $this->isEasyReader;
  }
  
  public function setIsLarge($isLarge)
  {
    $this->isLarge = $isLarge;
  }
  
  public function getIsLarge()
  {
    return $this->isLarge;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLastUpdated($lastUpdated)
  {
    $this->lastUpdated = $lastUpdated;
  }
  
  public function getLastUpdated()
  {
    return $this->lastUpdated;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTrackKind($trackKind)
  {
    $this->trackKind = $trackKind;
  }
  
  public function getTrackKind()
  {
    return $this->trackKind;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(CaptionSnippet::class, 'Google_Service_YouTube_CaptionSnippet');
