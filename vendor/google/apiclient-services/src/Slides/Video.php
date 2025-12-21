<?php


namespace Google\Service\Slides;

class Video extends \Google\Model
{
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_YOUTUBE = 'YOUTUBE';
  
  public const SOURCE_DRIVE = 'DRIVE';
  
  public $id;
  
  public $source;
  
  public $url;
  protected $videoPropertiesType = VideoProperties::class;
  protected $videoPropertiesDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setVideoProperties(VideoProperties $videoProperties)
  {
    $this->videoProperties = $videoProperties;
  }
  
  public function getVideoProperties()
  {
    return $this->videoProperties;
  }
}


class_alias(Video::class, 'Google_Service_Slides_Video');
