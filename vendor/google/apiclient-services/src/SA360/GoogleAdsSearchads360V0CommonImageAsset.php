<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonImageAsset extends \Google\Model
{
  
  public const MIME_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const MIME_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const MIME_TYPE_IMAGE_JPEG = 'IMAGE_JPEG';
  
  public const MIME_TYPE_IMAGE_GIF = 'IMAGE_GIF';
  
  public const MIME_TYPE_IMAGE_PNG = 'IMAGE_PNG';
  
  public const MIME_TYPE_FLASH = 'FLASH';
  
  public const MIME_TYPE_TEXT_HTML = 'TEXT_HTML';
  
  public const MIME_TYPE_PDF = 'PDF';
  
  public const MIME_TYPE_MSWORD = 'MSWORD';
  
  public const MIME_TYPE_MSEXCEL = 'MSEXCEL';
  
  public const MIME_TYPE_RTF = 'RTF';
  
  public const MIME_TYPE_AUDIO_WAV = 'AUDIO_WAV';
  
  public const MIME_TYPE_AUDIO_MP3 = 'AUDIO_MP3';
  
  public const MIME_TYPE_HTML5_AD_ZIP = 'HTML5_AD_ZIP';
  
  public $fileSize;
  protected $fullSizeType = GoogleAdsSearchads360V0CommonImageDimension::class;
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
  
  public function setFullSize(GoogleAdsSearchads360V0CommonImageDimension $fullSize)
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


class_alias(GoogleAdsSearchads360V0CommonImageAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonImageAsset');
