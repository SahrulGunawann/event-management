<?php


namespace Google\Service\AndroidManagement;

class ContentProviderEndpoint extends \Google\Collection
{
  protected $collection_key = 'signingCertsSha256';
  
  public $packageName;
  
  public $signingCertsSha256;
  
  public $uri;

  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setSigningCertsSha256($signingCertsSha256)
  {
    $this->signingCertsSha256 = $signingCertsSha256;
  }
  
  public function getSigningCertsSha256()
  {
    return $this->signingCertsSha256;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ContentProviderEndpoint::class, 'Google_Service_AndroidManagement_ContentProviderEndpoint');
