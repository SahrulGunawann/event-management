<?php


namespace Google\Service\PolyService;

class ImageError extends \Google\Model
{
  
  public $code;
  
  public $filePath;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
}


class_alias(ImageError::class, 'Google_Service_PolyService_ImageError');
