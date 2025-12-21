<?php


namespace Google\Service\Sheets;

class RichLinkProperties extends \Google\Model
{
  
  public $mimeType;
  
  public $uri;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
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


class_alias(RichLinkProperties::class, 'Google_Service_Sheets_RichLinkProperties');
