<?php


namespace Google\Service\Vision;

class AnnotateImageRequest extends \Google\Collection
{
  protected $collection_key = 'features';
  protected $featuresType = Feature::class;
  protected $featuresDataType = 'array';
  protected $imageType = Image::class;
  protected $imageDataType = '';
  protected $imageContextType = ImageContext::class;
  protected $imageContextDataType = '';

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setImage(Image $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageContext(ImageContext $imageContext)
  {
    $this->imageContext = $imageContext;
  }
  
  public function getImageContext()
  {
    return $this->imageContext;
  }
}


class_alias(AnnotateImageRequest::class, 'Google_Service_Vision_AnnotateImageRequest');
