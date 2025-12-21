<?php


namespace Google\Service\PolyService;

class AssetImportMessage extends \Google\Model
{
  
  public $code;
  
  public $filePath;
  
  public $imageError;
  protected $imageErrorType = ImageError::class;
  protected $imageErrorDataType = '';
  
  public $objParseError;
  protected $objParseErrorType = ObjParseError::class;
  protected $objParseErrorDataType = '';

  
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
  
  public function setImageError(ImageError $imageError)
  {
    $this->imageError = $imageError;
  }
  
  public function getImageError()
  {
    return $this->imageError;
  }
  
  public function setObjParseError(ObjParseError $objParseError)
  {
    $this->objParseError = $objParseError;
  }
  
  public function getObjParseError()
  {
    return $this->objParseError;
  }
}


class_alias(AssetImportMessage::class, 'Google_Service_PolyService_AssetImportMessage');
