<?php


namespace Google\Service\SecureSourceManager;

class FetchBlobResponse extends \Google\Model
{
  
  public $content;
  
  public $sha;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setSha($sha)
  {
    $this->sha = $sha;
  }
  
  public function getSha()
  {
    return $this->sha;
  }
}


class_alias(FetchBlobResponse::class, 'Google_Service_SecureSourceManager_FetchBlobResponse');
