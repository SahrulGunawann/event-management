<?php


namespace Google\Service\Walletobjects;

class ImageModuleData extends \Google\Model
{
  
  public $id;
  protected $mainImageType = Image::class;
  protected $mainImageDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMainImage(Image $mainImage)
  {
    $this->mainImage = $mainImage;
  }
  
  public function getMainImage()
  {
    return $this->mainImage;
  }
}


class_alias(ImageModuleData::class, 'Google_Service_Walletobjects_ImageModuleData');
