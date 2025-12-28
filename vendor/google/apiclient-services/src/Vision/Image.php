<?php


namespace Google\Service\Vision;

class Image extends \Google\Model
{
  
  public $content;
  protected $sourceType = ImageSource::class;
  protected $sourceDataType = '';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setSource(ImageSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(Image::class, 'Google_Service_Vision_Image');
