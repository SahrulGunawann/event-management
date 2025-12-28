<?php


namespace Google\Service\Walletobjects;

class UploadPrivateImageResponse extends \Google\Model
{
  
  public $privateImageId;

  
  public function setPrivateImageId($privateImageId)
  {
    $this->privateImageId = $privateImageId;
  }
  
  public function getPrivateImageId()
  {
    return $this->privateImageId;
  }
}


class_alias(UploadPrivateImageResponse::class, 'Google_Service_Walletobjects_UploadPrivateImageResponse');
