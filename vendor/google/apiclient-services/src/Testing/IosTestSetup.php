<?php


namespace Google\Service\Testing;

class IosTestSetup extends \Google\Collection
{
  protected $collection_key = 'pushFiles';
  protected $additionalIpasType = FileReference::class;
  protected $additionalIpasDataType = 'array';
  
  public $networkProfile;
  protected $pullDirectoriesType = IosDeviceFile::class;
  protected $pullDirectoriesDataType = 'array';
  protected $pushFilesType = IosDeviceFile::class;
  protected $pushFilesDataType = 'array';

  
  public function setAdditionalIpas($additionalIpas)
  {
    $this->additionalIpas = $additionalIpas;
  }
  
  public function getAdditionalIpas()
  {
    return $this->additionalIpas;
  }
  
  public function setNetworkProfile($networkProfile)
  {
    $this->networkProfile = $networkProfile;
  }
  
  public function getNetworkProfile()
  {
    return $this->networkProfile;
  }
  
  public function setPullDirectories($pullDirectories)
  {
    $this->pullDirectories = $pullDirectories;
  }
  
  public function getPullDirectories()
  {
    return $this->pullDirectories;
  }
  
  public function setPushFiles($pushFiles)
  {
    $this->pushFiles = $pushFiles;
  }
  
  public function getPushFiles()
  {
    return $this->pushFiles;
  }
}


class_alias(IosTestSetup::class, 'Google_Service_Testing_IosTestSetup');
