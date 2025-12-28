<?php


namespace Google\Service\Baremetalsolution;

class ListOSImagesResponse extends \Google\Collection
{
  protected $collection_key = 'osImages';
  
  public $nextPageToken;
  protected $osImagesType = OSImage::class;
  protected $osImagesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOsImages($osImages)
  {
    $this->osImages = $osImages;
  }
  
  public function getOsImages()
  {
    return $this->osImages;
  }
}


class_alias(ListOSImagesResponse::class, 'Google_Service_Baremetalsolution_ListOSImagesResponse');
