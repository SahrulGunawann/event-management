<?php


namespace Google\Service\SearchConsole;

class Image extends \Google\Model
{
  
  public $data;
  
  public $mimeType;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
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


class_alias(Image::class, 'Google_Service_SearchConsole_Image');
