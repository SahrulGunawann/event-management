<?php


namespace Google\Service\AndroidPublisher;

class SplitApkVariant extends \Google\Collection
{
  protected $collection_key = 'apkSet';
  protected $apkSetType = ApkSet::class;
  protected $apkSetDataType = 'array';
  protected $targetingType = VariantTargeting::class;
  protected $targetingDataType = '';
  
  public $variantNumber;

  
  public function setApkSet($apkSet)
  {
    $this->apkSet = $apkSet;
  }
  
  public function getApkSet()
  {
    return $this->apkSet;
  }
  
  public function setTargeting(VariantTargeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
  
  public function setVariantNumber($variantNumber)
  {
    $this->variantNumber = $variantNumber;
  }
  
  public function getVariantNumber()
  {
    return $this->variantNumber;
  }
}


class_alias(SplitApkVariant::class, 'Google_Service_AndroidPublisher_SplitApkVariant');
