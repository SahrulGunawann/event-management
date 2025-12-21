<?php


namespace Google\Service\SearchConsole;

class RunMobileFriendlyTestRequest extends \Google\Model
{
  
  public $requestScreenshot;
  
  public $url;

  
  public function setRequestScreenshot($requestScreenshot)
  {
    $this->requestScreenshot = $requestScreenshot;
  }
  
  public function getRequestScreenshot()
  {
    return $this->requestScreenshot;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(RunMobileFriendlyTestRequest::class, 'Google_Service_SearchConsole_RunMobileFriendlyTestRequest');
