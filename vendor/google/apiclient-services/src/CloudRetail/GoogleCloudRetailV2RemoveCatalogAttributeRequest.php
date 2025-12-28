<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RemoveCatalogAttributeRequest extends \Google\Model
{
  
  public $key;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GoogleCloudRetailV2RemoveCatalogAttributeRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RemoveCatalogAttributeRequest');
