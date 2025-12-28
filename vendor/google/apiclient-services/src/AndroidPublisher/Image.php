<?php


namespace Google\Service\AndroidPublisher;

class Image extends \Google\Model
{
  
  public $id;
  
  public $sha1;
  
  public $sha256;
  
  public $url;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSha1($sha1)
  {
    $this->sha1 = $sha1;
  }
  
  public function getSha1()
  {
    return $this->sha1;
  }
  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Image::class, 'Google_Service_AndroidPublisher_Image');
