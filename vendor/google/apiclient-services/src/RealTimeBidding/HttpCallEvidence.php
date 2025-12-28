<?php


namespace Google\Service\RealTimeBidding;

class HttpCallEvidence extends \Google\Collection
{
  protected $collection_key = 'urls';
  
  public $urls;

  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(HttpCallEvidence::class, 'Google_Service_RealTimeBidding_HttpCallEvidence');
