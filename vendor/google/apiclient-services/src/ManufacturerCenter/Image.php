<?php


namespace Google\Service\ManufacturerCenter;

class Image extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING_PROCESSING = 'PENDING_PROCESSING';
  
  public const STATUS_PENDING_CRAWL = 'PENDING_CRAWL';
  
  public const STATUS_OK = 'OK';
  
  public const STATUS_ROBOTED = 'ROBOTED';
  
  public const STATUS_XROBOTED = 'XROBOTED';
  
  public const STATUS_CRAWL_ERROR = 'CRAWL_ERROR';
  
  public const STATUS_PROCESSING_ERROR = 'PROCESSING_ERROR';
  
  public const STATUS_DECODING_ERROR = 'DECODING_ERROR';
  
  public const STATUS_TOO_BIG = 'TOO_BIG';
  
  public const STATUS_CRAWL_SKIPPED = 'CRAWL_SKIPPED';
  
  public const STATUS_HOSTLOADED = 'HOSTLOADED';
  
  public const STATUS_HTTP_404 = 'HTTP_404';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CRAWLED = 'CRAWLED';
  
  public const TYPE_UPLOADED = 'UPLOADED';
  
  public $imageUrl;
  
  public $status;
  
  public $type;

  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Image::class, 'Google_Service_ManufacturerCenter_Image');
