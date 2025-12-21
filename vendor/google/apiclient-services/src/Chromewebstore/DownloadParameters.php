<?php


namespace Google\Service\Chromewebstore;

class DownloadParameters extends \Google\Model
{
  
  public $allowGzipCompression;
  
  public $ignoreRange;

  
  public function setAllowGzipCompression($allowGzipCompression)
  {
    $this->allowGzipCompression = $allowGzipCompression;
  }
  
  public function getAllowGzipCompression()
  {
    return $this->allowGzipCompression;
  }
  
  public function setIgnoreRange($ignoreRange)
  {
    $this->ignoreRange = $ignoreRange;
  }
  
  public function getIgnoreRange()
  {
    return $this->ignoreRange;
  }
}


class_alias(DownloadParameters::class, 'Google_Service_Chromewebstore_DownloadParameters');
