<?php


namespace Google\Service\AndroidPublisher;

class BundlesListResponse extends \Google\Collection
{
  protected $collection_key = 'bundles';
  protected $bundlesType = Bundle::class;
  protected $bundlesDataType = 'array';
  
  public $kind;

  
  public function setBundles($bundles)
  {
    $this->bundles = $bundles;
  }
  
  public function getBundles()
  {
    return $this->bundles;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(BundlesListResponse::class, 'Google_Service_AndroidPublisher_BundlesListResponse');
