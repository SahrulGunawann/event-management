<?php


namespace Google\Service\StreetViewPublish;

class UploadRef extends \Google\Model
{
  
  public $uploadUrl;

  
  public function setUploadUrl($uploadUrl)
  {
    $this->uploadUrl = $uploadUrl;
  }
  
  public function getUploadUrl()
  {
    return $this->uploadUrl;
  }
}


class_alias(UploadRef::class, 'Google_Service_StreetViewPublish_UploadRef');
