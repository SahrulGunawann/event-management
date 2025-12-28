<?php


namespace Google\Service\MigrationCenterAPI;

class UpdateAssetRequest extends \Google\Model
{
  protected $assetType = Asset::class;
  protected $assetDataType = '';
  
  public $requestId;
  
  public $updateMask;

  
  public function setAsset(Asset $asset)
  {
    $this->asset = $asset;
  }
  
  public function getAsset()
  {
    return $this->asset;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateAssetRequest::class, 'Google_Service_MigrationCenterAPI_UpdateAssetRequest');
