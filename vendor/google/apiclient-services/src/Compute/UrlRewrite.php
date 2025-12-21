<?php


namespace Google\Service\Compute;

class UrlRewrite extends \Google\Model
{
  
  public $hostRewrite;
  
  public $pathPrefixRewrite;
  
  public $pathTemplateRewrite;

  
  public function setHostRewrite($hostRewrite)
  {
    $this->hostRewrite = $hostRewrite;
  }
  
  public function getHostRewrite()
  {
    return $this->hostRewrite;
  }
  
  public function setPathPrefixRewrite($pathPrefixRewrite)
  {
    $this->pathPrefixRewrite = $pathPrefixRewrite;
  }
  
  public function getPathPrefixRewrite()
  {
    return $this->pathPrefixRewrite;
  }
  
  public function setPathTemplateRewrite($pathTemplateRewrite)
  {
    $this->pathTemplateRewrite = $pathTemplateRewrite;
  }
  
  public function getPathTemplateRewrite()
  {
    return $this->pathTemplateRewrite;
  }
}


class_alias(UrlRewrite::class, 'Google_Service_Compute_UrlRewrite');
