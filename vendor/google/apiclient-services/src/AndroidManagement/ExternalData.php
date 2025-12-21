<?php


namespace Google\Service\AndroidManagement;

class ExternalData extends \Google\Model
{
  
  public $sha256Hash;
  
  public $url;

  
  public function setSha256Hash($sha256Hash)
  {
    $this->sha256Hash = $sha256Hash;
  }
  
  public function getSha256Hash()
  {
    return $this->sha256Hash;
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


class_alias(ExternalData::class, 'Google_Service_AndroidManagement_ExternalData');
