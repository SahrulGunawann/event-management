<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedVideoReference extends \Google\Collection
{
  protected $collection_key = 'format';
  
  public $format;
  
  public $status;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AppsDynamiteSharedVideoReference::class, 'Google_Service_CloudSearch_AppsDynamiteSharedVideoReference');
