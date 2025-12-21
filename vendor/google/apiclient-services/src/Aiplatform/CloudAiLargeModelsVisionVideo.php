<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionVideo extends \Google\Model
{
  
  public $encodedVideo;
  
  public $encoding;
  
  public $text;
  
  public $uri;
  
  public $video;

  
  public function setEncodedVideo($encodedVideo)
  {
    $this->encodedVideo = $encodedVideo;
  }
  
  public function getEncodedVideo()
  {
    return $this->encodedVideo;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVideo($video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(CloudAiLargeModelsVisionVideo::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionVideo');
