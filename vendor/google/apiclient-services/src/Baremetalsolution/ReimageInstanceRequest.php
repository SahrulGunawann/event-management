<?php


namespace Google\Service\Baremetalsolution;

class ReimageInstanceRequest extends \Google\Collection
{
  protected $collection_key = 'sshKeys';
  
  public $kmsKeyVersion;
  
  public $osImage;
  
  public $sshKeys;

  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  
  public function setOsImage($osImage)
  {
    $this->osImage = $osImage;
  }
  
  public function getOsImage()
  {
    return $this->osImage;
  }
  
  public function setSshKeys($sshKeys)
  {
    $this->sshKeys = $sshKeys;
  }
  
  public function getSshKeys()
  {
    return $this->sshKeys;
  }
}


class_alias(ReimageInstanceRequest::class, 'Google_Service_Baremetalsolution_ReimageInstanceRequest');
