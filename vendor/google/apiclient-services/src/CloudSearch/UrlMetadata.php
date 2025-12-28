<?php


namespace Google\Service\CloudSearch;

class UrlMetadata extends \Google\Model
{
  
  public $domain;
  protected $gwsUrlType = SafeUrlProto::class;
  protected $gwsUrlDataType = '';
  
  public $gwsUrlExpirationTimestamp;
  
  public $imageHeight;
  
  public $imageUrl;
  
  public $imageWidth;
  
  public $intImageHeight;
  
  public $intImageWidth;
  
  public $mimeType;
  protected $redirectUrlType = SafeUrlProto::class;
  protected $redirectUrlDataType = '';
  
  public $shouldNotRender;
  
  public $snippet;
  
  public $title;
  protected $urlType = SafeUrlProto::class;
  protected $urlDataType = '';
  
  public $urlSource;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGwsUrl(SafeUrlProto $gwsUrl)
  {
    $this->gwsUrl = $gwsUrl;
  }
  
  public function getGwsUrl()
  {
    return $this->gwsUrl;
  }
  
  public function setGwsUrlExpirationTimestamp($gwsUrlExpirationTimestamp)
  {
    $this->gwsUrlExpirationTimestamp = $gwsUrlExpirationTimestamp;
  }
  
  public function getGwsUrlExpirationTimestamp()
  {
    return $this->gwsUrlExpirationTimestamp;
  }
  
  public function setImageHeight($imageHeight)
  {
    $this->imageHeight = $imageHeight;
  }
  
  public function getImageHeight()
  {
    return $this->imageHeight;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setImageWidth($imageWidth)
  {
    $this->imageWidth = $imageWidth;
  }
  
  public function getImageWidth()
  {
    return $this->imageWidth;
  }
  
  public function setIntImageHeight($intImageHeight)
  {
    $this->intImageHeight = $intImageHeight;
  }
  
  public function getIntImageHeight()
  {
    return $this->intImageHeight;
  }
  
  public function setIntImageWidth($intImageWidth)
  {
    $this->intImageWidth = $intImageWidth;
  }
  
  public function getIntImageWidth()
  {
    return $this->intImageWidth;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setRedirectUrl(SafeUrlProto $redirectUrl)
  {
    $this->redirectUrl = $redirectUrl;
  }
  
  public function getRedirectUrl()
  {
    return $this->redirectUrl;
  }
  
  public function setShouldNotRender($shouldNotRender)
  {
    $this->shouldNotRender = $shouldNotRender;
  }
  
  public function getShouldNotRender()
  {
    return $this->shouldNotRender;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUrl(SafeUrlProto $url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setUrlSource($urlSource)
  {
    $this->urlSource = $urlSource;
  }
  
  public function getUrlSource()
  {
    return $this->urlSource;
  }
}


class_alias(UrlMetadata::class, 'Google_Service_CloudSearch_UrlMetadata');
