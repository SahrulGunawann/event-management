<?php


namespace Google\Service\PolyService;

class RemixInfo extends \Google\Collection
{
  protected $collection_key = 'sourceAsset';
  
  public $sourceAsset;

  
  public function setSourceAsset($sourceAsset)
  {
    $this->sourceAsset = $sourceAsset;
  }
  
  public function getSourceAsset()
  {
    return $this->sourceAsset;
  }
}


class_alias(RemixInfo::class, 'Google_Service_PolyService_RemixInfo');
