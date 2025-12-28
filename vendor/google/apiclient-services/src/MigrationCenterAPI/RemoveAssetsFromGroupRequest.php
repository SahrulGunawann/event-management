<?php


namespace Google\Service\MigrationCenterAPI;

class RemoveAssetsFromGroupRequest extends \Google\Model
{
  
  public $allowMissing;
  protected $assetsType = AssetList::class;
  protected $assetsDataType = '';
  
  public $requestId;

  
  public function setAllowMissing($allowMissing)
  {
    $this->allowMissing = $allowMissing;
  }
  
  public function getAllowMissing()
  {
    return $this->allowMissing;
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


class_alias(RemoveAssetsFromGroupRequest::class, 'Google_Service_MigrationCenterAPI_RemoveAssetsFromGroupRequest');
