<?php


namespace Google\Service\AndroidPublisher;

class Apk extends \Google\Model
{
  protected $binaryType = ApkBinary::class;
  protected $binaryDataType = '';
  
  public $versionCode;

  
  public function setBinary(ApkBinary $binary)
  {
    $this->binary = $binary;
  }
  
  public function getBinary()
  {
    return $this->binary;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
}


class_alias(Apk::class, 'Google_Service_AndroidPublisher_Apk');
