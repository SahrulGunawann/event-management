<?php


namespace Google\Service\Walletobjects;

class UploadPrivateDataResponse extends \Google\Model
{
  
  public $privateContentId;

  
  public function setPrivateContentId($privateContentId)
  {
    $this->privateContentId = $privateContentId;
  }
  
  public function getPrivateContentId()
  {
    return $this->privateContentId;
  }
}


class_alias(UploadPrivateDataResponse::class, 'Google_Service_Walletobjects_UploadPrivateDataResponse');
