<?php


namespace Google\Service\AndroidPublisher;

class ImagesUploadResponse extends \Google\Model
{
  protected $imageType = Image::class;
  protected $imageDataType = '';

  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
}


class_alias(ImagesUploadResponse::class, 'Google_Service_AndroidPublisher_ImagesUploadResponse');
