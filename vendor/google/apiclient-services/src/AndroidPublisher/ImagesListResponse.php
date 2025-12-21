<?php


namespace Google\Service\AndroidPublisher;

class ImagesListResponse extends \Google\Collection
{
  protected $collection_key = 'images';
  protected $imagesType = Image::class;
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


class_alias(ImagesListResponse::class, 'Google_Service_AndroidPublisher_ImagesListResponse');
