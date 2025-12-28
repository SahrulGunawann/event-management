<?php


namespace Google\Service\AndroidEnterprise;

class WebAppIcon extends \Google\Model
{
  
  public $imageData;

  
  public function setImageData($imageData)
  {
    $this->imageData = $imageData;
  }
  
  public function getImageData()
  {
    return $this->imageData;
  }
}


class_alias(WebAppIcon::class, 'Google_Service_AndroidEnterprise_WebAppIcon');
