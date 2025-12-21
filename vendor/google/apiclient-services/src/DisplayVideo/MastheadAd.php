<?php


namespace Google\Service\DisplayVideo;

class MastheadAd extends \Google\Collection
{
  
  public const VIDEO_ASPECT_RATIO_VIDEO_ASPECT_RATIO_UNSPECIFIED = 'VIDEO_ASPECT_RATIO_UNSPECIFIED';
  
  public const VIDEO_ASPECT_RATIO_VIDEO_ASPECT_RATIO_WIDESCREEN = 'VIDEO_ASPECT_RATIO_WIDESCREEN';
  
  public const VIDEO_ASPECT_RATIO_VIDEO_ASPECT_RATIO_FIXED_16_9 = 'VIDEO_ASPECT_RATIO_FIXED_16_9';
  protected $collection_key = 'companionYoutubeVideos';
  
  public $autoplayVideoDuration;
  
  public $autoplayVideoStartMillisecond;
  
  public $callToActionButtonLabel;
  
  public $callToActionFinalUrl;
  
  public $callToActionTrackingUrl;
  protected $companionYoutubeVideosType = YoutubeVideoDetails::class;
  protected $companionYoutubeVideosDataType = 'array';
  
  public $description;
  
  public $headline;
  
  public $showChannelArt;
  protected $videoType = YoutubeVideoDetails::class;
  protected $videoDataType = '';
  
  public $videoAspectRatio;

  
  public function setAutoplayVideoDuration($autoplayVideoDuration)
  {
    $this->autoplayVideoDuration = $autoplayVideoDuration;
  }
  
  public function getAutoplayVideoDuration()
  {
    return $this->autoplayVideoDuration;
  }
  
  public function setAutoplayVideoStartMillisecond($autoplayVideoStartMillisecond)
  {
    $this->autoplayVideoStartMillisecond = $autoplayVideoStartMillisecond;
  }
  
  public function getAutoplayVideoStartMillisecond()
  {
    return $this->autoplayVideoStartMillisecond;
  }
  
  public function setCallToActionButtonLabel($callToActionButtonLabel)
  {
    $this->callToActionButtonLabel = $callToActionButtonLabel;
  }
  
  public function getCallToActionButtonLabel()
  {
    return $this->callToActionButtonLabel;
  }
  
  public function setCallToActionFinalUrl($callToActionFinalUrl)
  {
    $this->callToActionFinalUrl = $callToActionFinalUrl;
  }
  
  public function getCallToActionFinalUrl()
  {
    return $this->callToActionFinalUrl;
  }
  
  public function setCallToActionTrackingUrl($callToActionTrackingUrl)
  {
    $this->callToActionTrackingUrl = $callToActionTrackingUrl;
  }
  
  public function getCallToActionTrackingUrl()
  {
    return $this->callToActionTrackingUrl;
  }
  
  public function setCompanionYoutubeVideos($companionYoutubeVideos)
  {
    $this->companionYoutubeVideos = $companionYoutubeVideos;
  }
  
  public function getCompanionYoutubeVideos()
  {
    return $this->companionYoutubeVideos;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
  
  public function setShowChannelArt($showChannelArt)
  {
    $this->showChannelArt = $showChannelArt;
  }
  
  public function getShowChannelArt()
  {
    return $this->showChannelArt;
  }
  
  public function setVideo(YoutubeVideoDetails $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
  
  public function setVideoAspectRatio($videoAspectRatio)
  {
    $this->videoAspectRatio = $videoAspectRatio;
  }
  
  public function getVideoAspectRatio()
  {
    return $this->videoAspectRatio;
  }
}


class_alias(MastheadAd::class, 'Google_Service_DisplayVideo_MastheadAd');
