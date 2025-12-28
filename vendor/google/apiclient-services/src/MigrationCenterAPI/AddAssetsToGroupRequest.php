<?php


namespace Google\Service\MigrationCenterAPI;

class AddAssetsToGroupRequest extends \Google\Model
{
  
  public $allowExisting;
  protected $assetsType = AssetList::class;
  protected $assetsDataType = '';
  
  public $requestId;

  
  public function setAllowExisting($allowExisting)
  {
    $this->allowExisting = $allowExisting;
  }
  
  public function getAllowExisting()
  {
    return $this->allowExisting;
  }
  
  public function setAssets(AssetList $assets)
  {
    $this->assets = $assets;
  }
  
  public function getAssets()
  {
    return $this->assets;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(AddAssetsToGroupRequest::class, 'Google_Service_MigrationCenterAPI_AddAssetsToGroupRequest');
