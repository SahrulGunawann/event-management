<?php


namespace Google\Service\ContainerAnalysis;

class ImageNote extends \Google\Model
{
  protected $fingerprintType = Fingerprint::class;
  protected $fingerprintDataType = '';
  
  public $resourceUrl;

  
  public function setFingerprint(Fingerprint $fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setResourceUrl($resourceUrl)
  {
    $this->resourceUrl = $resourceUrl;
  }
  
  public function getResourceUrl()
  {
    return $this->resourceUrl;
  }
}


class_alias(ImageNote::class, 'Google_Service_ContainerAnalysis_ImageNote');
