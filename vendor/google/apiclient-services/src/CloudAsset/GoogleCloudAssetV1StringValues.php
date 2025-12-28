<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1StringValues extends \Google\Collection
{
  protected $collection_key = 'deniedValues';
  
  public $allowedValues;
  
  public $deniedValues;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setDeniedValues($deniedValues)
  {
    $this->deniedValues = $deniedValues;
  }
  
  public function getDeniedValues()
  {
    return $this->deniedValues;
  }
}


class_alias(GoogleCloudAssetV1StringValues::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1StringValues');
