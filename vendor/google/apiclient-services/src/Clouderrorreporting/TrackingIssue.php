<?php


namespace Google\Service\Clouderrorreporting;

class TrackingIssue extends \Google\Model
{
  
  public $url;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(TrackingIssue::class, 'Google_Service_Clouderrorreporting_TrackingIssue');
