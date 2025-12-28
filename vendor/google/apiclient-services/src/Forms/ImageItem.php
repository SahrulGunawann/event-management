<?php


namespace Google\Service\Forms;

class ImageItem extends \Google\Model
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


class_alias(ImageItem::class, 'Google_Service_Forms_ImageItem');
