<?php


namespace Google\Service\CloudSearch;

class PackagingServiceClient extends \Google\Model
{
  
  public $androidPackageName;
  
  public $iosAppStoreId;
  
  public $iosBundleId;
  
  public $type;

  
  public function setAndroidPackageName($androidPackageName)
  {
    $this->androidPackageName = $androidPackageName;
  }
  
  public function getAndroidPackageName()
  {
    return $this->androidPackageName;
  }
  
  public function setIosAppStoreId($iosAppStoreId)
  {
    $this->iosAppStoreId = $iosAppStoreId;
  }
  
  public function getIosAppStoreId()
  {
    return $this->iosAppStoreId;
  }
  
  public function setIosBundleId($iosBundleId)
  {
    $this->iosBundleId = $iosBundleId;
  }
  
  public function getIosBundleId()
  {
    return $this->iosBundleId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PackagingServiceClient::class, 'Google_Service_CloudSearch_PackagingServiceClient');
