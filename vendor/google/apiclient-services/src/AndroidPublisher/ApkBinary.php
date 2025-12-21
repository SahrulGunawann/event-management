<?php


namespace Google\Service\AndroidPublisher;

class ApkBinary extends \Google\Model
{
  
  public $sha1;
  
  public $sha256;

  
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
}


class_alias(ApkBinary::class, 'Google_Service_AndroidPublisher_ApkBinary');
