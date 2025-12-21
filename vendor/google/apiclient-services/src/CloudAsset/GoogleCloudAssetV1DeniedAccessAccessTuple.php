<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1DeniedAccessAccessTuple extends \Google\Model
{
  protected $accessType = GoogleCloudAssetV1DeniedAccessAccess::class;
  protected $accessDataType = '';
  protected $identityType = GoogleCloudAssetV1DeniedAccessIdentity::class;
  protected $identityDataType = '';
  protected $resourceType = GoogleCloudAssetV1DeniedAccessResource::class;
  protected $resourceDataType = '';

  
  public function setAccess(GoogleCloudAssetV1DeniedAccessAccess $access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setIdentity(GoogleCloudAssetV1DeniedAccessIdentity $identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setResource(GoogleCloudAssetV1DeniedAccessResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(GoogleCloudAssetV1DeniedAccessAccessTuple::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1DeniedAccessAccessTuple');
