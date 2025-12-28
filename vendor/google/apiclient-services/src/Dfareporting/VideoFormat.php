<?php


namespace Google\Service\Dfareporting;

class VideoFormat extends \Google\Model
{
  public const FILE_TYPE_FLV = 'FLV';
  public const FILE_TYPE_THREEGPP = 'THREEGPP';
  public const FILE_TYPE_MP4 = 'MP4';
  public const FILE_TYPE_WEBM = 'WEBM';
  public const FILE_TYPE_M3U8 = 'M3U8';
  
  public $fileType;
  
  public $id;
  
  public $kind;
  protected $resolutionType = Size::class;
  protected $resolutionDataType = '';
  
  public $targetBitRate;

  
  public function setFileType($fileType)
  {
    $this->fileType = $fileType;
  }
  
  public function getFileType()
  {
    return $this->fileType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResolution(Size $resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
  
  public function setTargetBitRate($targetBitRate)
  {
    $this->targetBitRate = $targetBitRate;
  }
  
  public function getTargetBitRate()
  {
    return $this->targetBitRate;
  }
}


class_alias(VideoFormat::class, 'Google_Service_Dfareporting_VideoFormat');
