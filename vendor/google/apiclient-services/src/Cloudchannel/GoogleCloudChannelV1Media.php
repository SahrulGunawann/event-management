<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Media extends \Google\Model
{
  
  public const TYPE_MEDIA_TYPE_UNSPECIFIED = 'MEDIA_TYPE_UNSPECIFIED';
  
  public const TYPE_MEDIA_TYPE_IMAGE = 'MEDIA_TYPE_IMAGE';
  
  public $content;
  
  public $title;
  
  public $type;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(GoogleCloudChannelV1Media::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Media');
