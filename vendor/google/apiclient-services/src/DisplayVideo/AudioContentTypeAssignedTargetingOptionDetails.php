<?php


namespace Google\Service\DisplayVideo;

class AudioContentTypeAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const AUDIO_CONTENT_TYPE_AUDIO_CONTENT_TYPE_UNSPECIFIED = 'AUDIO_CONTENT_TYPE_UNSPECIFIED';
  
  public const AUDIO_CONTENT_TYPE_AUDIO_CONTENT_TYPE_UNKNOWN = 'AUDIO_CONTENT_TYPE_UNKNOWN';
  
  public const AUDIO_CONTENT_TYPE_AUDIO_CONTENT_TYPE_MUSIC = 'AUDIO_CONTENT_TYPE_MUSIC';
  
  public const AUDIO_CONTENT_TYPE_AUDIO_CONTENT_TYPE_BROADCAST = 'AUDIO_CONTENT_TYPE_BROADCAST';
  
  public const AUDIO_CONTENT_TYPE_AUDIO_CONTENT_TYPE_PODCAST = 'AUDIO_CONTENT_TYPE_PODCAST';
  
  public $audioContentType;

  
  public function setAudioContentType($audioContentType)
  {
    $this->audioContentType = $audioContentType;
  }
  
  public function getAudioContentType()
  {
    return $this->audioContentType;
  }
}


class_alias(AudioContentTypeAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_AudioContentTypeAssignedTargetingOptionDetails');
