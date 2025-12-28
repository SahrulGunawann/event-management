<?php


namespace Google\Service\AndroidPublisher;

class GeneratedSplitApk extends \Google\Model
{
  
  public $downloadId;
  
  public $moduleName;
  
  public $splitId;
  
  public $variantId;

  
  public function setDownloadId($downloadId)
  {
    $this->downloadId = $downloadId;
  }
  
  public function getDownloadId()
  {
    return $this->downloadId;
  }
  
  public function setModuleName($moduleName)
  {
    $this->moduleName = $moduleName;
  }
  
  public function getModuleName()
  {
    return $this->moduleName;
  }
  
  public function setSplitId($splitId)
  {
    $this->splitId = $splitId;
  }
  
  public function getSplitId()
  {
    return $this->splitId;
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


class_alias(GeneratedSplitApk::class, 'Google_Service_AndroidPublisher_GeneratedSplitApk');
