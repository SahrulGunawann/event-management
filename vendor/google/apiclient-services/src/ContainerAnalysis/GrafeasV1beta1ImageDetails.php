<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1ImageDetails extends \Google\Model
{
  protected $derivedImageType = Derived::class;
  protected $derivedImageDataType = '';

  
  public function setDerivedImage(Derived $derivedImage)
  {
    $this->derivedImage = $derivedImage;
  }
  
  public function getDerivedImage()
  {
    return $this->derivedImage;
  }
}


class_alias(GrafeasV1beta1ImageDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1ImageDetails');
