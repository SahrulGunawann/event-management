<?php


namespace Google\Service\Chromewebstore;

class UploadItemPackageResponse extends \Google\Model
{
  
  public const UPLOAD_STATE_UPLOAD_STATE_UNSPECIFIED = 'UPLOAD_STATE_UNSPECIFIED';
  
  public const UPLOAD_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const UPLOAD_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const UPLOAD_STATE_FAILED = 'FAILED';
  
  public const UPLOAD_STATE_NOT_FOUND = 'NOT_FOUND';
  
  public $crxVersion;
  
  public $itemId;
  
  public $name;
  
  public $uploadState;

  
  public function setCrxVersion($crxVersion)
  {
    $this->crxVersion = $crxVersion;
  }
  
  public function getCrxVersion()
  {
    return $this->crxVersion;
  }
  
  public function setItemId($itemId)
  {
    $this->itemId = $itemId;
  }
  
  public function getItemId()
  {
    return $this->itemId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUploadState($uploadState)
  {
    $this->uploadState = $uploadState;
  }
  
  public function getUploadState()
  {
    return $this->uploadState;
  }
}


class_alias(UploadItemPackageResponse::class, 'Google_Service_Chromewebstore_UploadItemPackageResponse');
