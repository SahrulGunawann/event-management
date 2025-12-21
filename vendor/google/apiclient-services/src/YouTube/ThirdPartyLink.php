<?php


namespace Google\Service\YouTube;

class ThirdPartyLink extends \Google\Model
{
  
  public $etag;
  
  public $kind;
  
  public $linkingToken;
  protected $snippetType = ThirdPartyLinkSnippet::class;
  protected $snippetDataType = '';
  protected $statusType = ThirdPartyLinkStatus::class;
  protected $statusDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLinkingToken($linkingToken)
  {
    $this->linkingToken = $linkingToken;
  }
  
  public function getLinkingToken()
  {
    return $this->linkingToken;
  }
  
  public function setSnippet(ThirdPartyLinkSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatus(ThirdPartyLinkStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ThirdPartyLink::class, 'Google_Service_YouTube_ThirdPartyLink');
