<?php


namespace Google\Service\RealTimeBidding;

class UrlDownloadSize extends \Google\Model
{
  
  public $downloadSizeKb;
  
  public $normalizedUrl;

  
  public function setDownloadSizeKb($downloadSizeKb)
  {
    $this->downloadSizeKb = $downloadSizeKb;
  }
  
  public function getDownloadSizeKb()
  {
    return $this->downloadSizeKb;
  }
  
  public function setNormalizedUrl($normalizedUrl)
  {
    $this->normalizedUrl = $normalizedUrl;
  }
  
  public function getNormalizedUrl()
  {
    return $this->normalizedUrl;
  }
}


class_alias(UrlDownloadSize::class, 'Google_Service_RealTimeBidding_UrlDownloadSize');
