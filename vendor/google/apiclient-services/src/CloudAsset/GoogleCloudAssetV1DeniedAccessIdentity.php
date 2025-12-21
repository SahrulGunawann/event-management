<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1DeniedAccessIdentity extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudAssetV1DeniedAccessIdentity::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1DeniedAccessIdentity');
