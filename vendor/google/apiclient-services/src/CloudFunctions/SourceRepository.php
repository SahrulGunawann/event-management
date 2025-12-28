<?php


namespace Google\Service\CloudFunctions;

class SourceRepository extends \Google\Model
{
  
  public $deployedUrl;
  
  public $url;

  
  public function setDeployedUrl($deployedUrl)
  {
    $this->deployedUrl = $deployedUrl;
  }
  
  public function getDeployedUrl()
  {
    return $this->deployedUrl;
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


class_alias(SourceRepository::class, 'Google_Service_CloudFunctions_SourceRepository');
