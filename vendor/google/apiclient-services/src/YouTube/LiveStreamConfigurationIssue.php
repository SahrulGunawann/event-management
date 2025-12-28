<?php


namespace Google\Service\YouTube;

class LiveStreamConfigurationIssue extends \Google\Model
{
  public const SEVERITY_info = 'info';
  public const SEVERITY_warning = 'warning';
  public const SEVERITY_error = 'error';
  public const TYPE_gopSizeOver = 'gopSizeOver';
  public const TYPE_gopSizeLong = 'gopSizeLong';
  public const TYPE_gopSizeShort = 'gopSizeShort';
  public const TYPE_openGop = 'openGop';
  public const TYPE_badContainer = 'badContainer';
  public const TYPE_audioBitrateHigh = 'audioBitrateHigh';
  public const TYPE_audioBitrateLow = 'audioBitrateLow';
  public const TYPE_audioSampleRate = 'audioSampleRate';
  public const TYPE_bitrateHigh = 'bitrateHigh';
  public const TYPE_bitrateLow = 'bitrateLow';
  public const TYPE_audioCodec = 'audioCodec';
  public const TYPE_videoCodec = 'videoCodec';
  public const TYPE_noAudioStream = 'noAudioStream';
  public const TYPE_noVideoStream = 'noVideoStream';
  public const TYPE_multipleVideoStreams = 'multipleVideoStreams';
  public const TYPE_multipleAudioStreams = 'multipleAudioStreams';
  public const TYPE_audioTooManyChannels = 'audioTooManyChannels';
  public const TYPE_interlacedVideo = 'interlacedVideo';
  public const TYPE_frameRateHigh = 'frameRateHigh';
  public const TYPE_resolutionMismatch = 'resolutionMismatch';
  public const TYPE_videoCodecMismatch = 'videoCodecMismatch';
  public const TYPE_videoInterlaceMismatch = 'videoInterlaceMismatch';
  public const TYPE_videoProfileMismatch = 'videoProfileMismatch';
  public const TYPE_videoBitrateMismatch = 'videoBitrateMismatch';
  public const TYPE_framerateMismatch = 'framerateMismatch';
  public const TYPE_gopMismatch = 'gopMismatch';
  public const TYPE_audioSampleRateMismatch = 'audioSampleRateMismatch';
  public const TYPE_audioStereoMismatch = 'audioStereoMismatch';
  public const TYPE_audioCodecMismatch = 'audioCodecMismatch';
  public const TYPE_audioBitrateMismatch = 'audioBitrateMismatch';
  public const TYPE_videoResolutionSuboptimal = 'videoResolutionSuboptimal';
  public const TYPE_videoResolutionUnsupported = 'videoResolutionUnsupported';
  public const TYPE_videoIngestionStarved = 'videoIngestionStarved';
  public const TYPE_videoIngestionFasterThanRealtime = 'videoIngestionFasterThanRealtime';
  
  public $description;
  
  public $reason;
  
  public $severity;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(LiveStreamConfigurationIssue::class, 'Google_Service_YouTube_LiveStreamConfigurationIssue');
