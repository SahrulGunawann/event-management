<?php


namespace Google\Service\AndroidPublisher;

class GeneratedStandaloneApk extends \Google\Model
{
  
  public $downloadId;
  
  public $variantId;

  
  public function setDownloadId($downloadId)
  {
    $this->downloadId = $downloadId;
  }
  
  public function getDownloadId()
  {
    return $this->downloadId;
  }
  
  public function setVariantId($variantId)
  {
    $this->variantId = $variantId;
  }
  
  public function getVariantId()
  {
    return $this->variantId;
  }
}


class_alias(GeneratedStandaloneApk::class, 'Google_Service_AndroidPublisher_GeneratedStandaloneApk');
