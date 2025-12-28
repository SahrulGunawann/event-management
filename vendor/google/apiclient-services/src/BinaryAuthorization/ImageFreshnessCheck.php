<?php


namespace Google\Service\BinaryAuthorization;

class ImageFreshnessCheck extends \Google\Model
{
  
  public $maxUploadAgeDays;

  
  public function setMaxUploadAgeDays($maxUploadAgeDays)
  {
    $this->maxUploadAgeDays = $maxUploadAgeDays;
  }
  
  public function getMaxUploadAgeDays()
  {
    return $this->maxUploadAgeDays;
  }
}


class_alias(ImageFreshnessCheck::class, 'Google_Service_BinaryAuthorization_ImageFreshnessCheck');
