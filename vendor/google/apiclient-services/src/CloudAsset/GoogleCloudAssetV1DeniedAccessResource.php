<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1DeniedAccessResource extends \Google\Model
{
  
  public $fullResourceName;

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(GoogleCloudAssetV1DeniedAccessResource::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1DeniedAccessResource');
