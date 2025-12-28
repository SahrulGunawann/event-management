<?php


namespace Google\Service\Docs;

class RichLinkProperties extends \Google\Model
{
  
  public $mimeType;
  
  public $title;
  
  public $uri;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RichLinkProperties::class, 'Google_Service_Docs_RichLinkProperties');
