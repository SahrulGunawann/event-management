<?php


namespace Google\Service\RealTimeBidding;

class MediaFile extends \Google\Model
{
  
  public const MIME_TYPE_VIDEO_MIME_TYPE_UNSPECIFIED = 'VIDEO_MIME_TYPE_UNSPECIFIED';
  
  public const MIME_TYPE_MIME_VIDEO_XFLV = 'MIME_VIDEO_XFLV';
  
  public const MIME_TYPE_MIME_VIDEO_WEBM = 'MIME_VIDEO_WEBM';
  
  public const MIME_TYPE_MIME_VIDEO_MP4 = 'MIME_VIDEO_MP4';
  
  public const MIME_TYPE_MIME_VIDEO_OGG = 'MIME_VIDEO_OGG';
  
  public const MIME_TYPE_MIME_VIDEO_YT_HOSTED = 'MIME_VIDEO_YT_HOSTED';
  
  public const MIME_TYPE_MIME_VIDEO_X_MS_WMV = 'MIME_VIDEO_X_MS_WMV';
  
  public const MIME_TYPE_MIME_VIDEO_3GPP = 'MIME_VIDEO_3GPP';
  
  public const MIME_TYPE_MIME_VIDEO_MOV = 'MIME_VIDEO_MOV';
  
  public const MIME_TYPE_MIME_APPLICATION_SWF = 'MIME_APPLICATION_SWF';
  
  public const MIME_TYPE_MIME_APPLICATION_SURVEY = 'MIME_APPLICATION_SURVEY';
  
  public const MIME_TYPE_MIME_APPLICATION_JAVASCRIPT = 'MIME_APPLICATION_JAVASCRIPT';
  
  public const MIME_TYPE_MIME_APPLICATION_SILVERLIGHT = 'MIME_APPLICATION_SILVERLIGHT';
  
  public const MIME_TYPE_MIME_APPLICATION_MPEGURL = 'MIME_APPLICATION_MPEGURL';
  
  public const MIME_TYPE_MIME_APPLICATION_MPEGDASH = 'MIME_APPLICATION_MPEGDASH';
  
  public const MIME_TYPE_MIME_AUDIO_MP4A = 'MIME_AUDIO_MP4A';
  
  public const MIME_TYPE_MIME_AUDIO_MP3 = 'MIME_AUDIO_MP3';
  
  public const MIME_TYPE_MIME_AUDIO_OGG = 'MIME_AUDIO_OGG';
  
  public $bitrate;
  
  public $mimeType;

  
  public function setBitrate($bitrate)
  {
    $this->bitrate = $bitrate;
  }
  
  public function getBitrate()
  {
    return $this->bitrate;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(MediaFile::class, 'Google_Service_RealTimeBidding_MediaFile');
