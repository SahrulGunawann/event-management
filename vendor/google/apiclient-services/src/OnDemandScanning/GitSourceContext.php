<?php


namespace Google\Service\OnDemandScanning;

class GitSourceContext extends \Google\Model
{
  
  public $revisionId;
  
  public $url;

  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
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


class_alias(GitSourceContext::class, 'Google_Service_OnDemandScanning_GitSourceContext');
