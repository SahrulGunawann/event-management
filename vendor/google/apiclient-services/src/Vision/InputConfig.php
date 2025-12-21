<?php


namespace Google\Service\Vision;

class InputConfig extends \Google\Model
{
  
  public $content;
  protected $gcsSourceType = GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGcsSource(GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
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


class_alias(InputConfig::class, 'Google_Service_Vision_InputConfig');
