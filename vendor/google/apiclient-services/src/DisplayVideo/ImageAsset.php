<?php


namespace Google\Service\DisplayVideo;

class ImageAsset extends \Google\Model
{
  
  public $fileSize;
  protected $fullSizeType = Dimensions::class;
  protected $fullSizeDataType = '';
  
  public $mimeType;

  
  public function setFileSize($fileSize)
  {
    $this->fileSize = $fileSize;
  }
  
  public function getFileSize()
  {
    return $this->fileSize;
  }
  
  public function setFullSize(Dimensions $fullSize)
  {
    $this->fullSize = $fullSize;
  }
  
  public function getFullSize()
  {
    return $this->fullSize;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(ImageAsset::class, 'Google_Service_DisplayVideo_ImageAsset');
