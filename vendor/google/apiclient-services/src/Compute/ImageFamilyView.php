<?php


namespace Google\Service\Compute;

class ImageFamilyView extends \Google\Model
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


class_alias(ImageFamilyView::class, 'Google_Service_Compute_ImageFamilyView');
