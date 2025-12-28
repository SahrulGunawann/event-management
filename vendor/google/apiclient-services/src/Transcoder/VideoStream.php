<?php


namespace Google\Service\Transcoder;

class VideoStream extends \Google\Model
{
  protected $h264Type = H264CodecSettings::class;
  protected $h264DataType = '';
  protected $h265Type = H265CodecSettings::class;
  protected $h265DataType = '';
  protected $vp9Type = Vp9CodecSettings::class;
  protected $vp9DataType = '';

  
  public function setH264(H264CodecSettings $h264)
  {
    $this->h264 = $h264;
  }
  
  public function getH264()
  {
    return $this->h264;
  }
  
  public function setH265(H265CodecSettings $h265)
  {
    $this->h265 = $h265;
  }
  
  public function getH265()
  {
    return $this->h265;
  }
  
  public function setVp9(Vp9CodecSettings $vp9)
  {
    $this->vp9 = $vp9;
  }
  
  public function getVp9()
  {
    return $this->vp9;
  }
}


class_alias(VideoStream::class, 'Google_Service_Transcoder_VideoStream');
