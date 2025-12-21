<?php


namespace Google\Service\Baremetalsolution;

class FetchInstanceProvisioningSettingsResponse extends \Google\Collection
{
  protected $collection_key = 'images';
  protected $imagesType = OSImage::class;
  protected $imagesDataType = 'array';

  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
}


class_alias(FetchInstanceProvisioningSettingsResponse::class, 'Google_Service_Baremetalsolution_FetchInstanceProvisioningSettingsResponse');
