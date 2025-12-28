<?php


namespace Google\Service\Testing;

class ApkSplits extends \Google\Collection
{
  protected $collection_key = 'bundleSplits';
  protected $bundleSplitsType = FileReference::class;
  protected $bundleSplitsDataType = 'array';

  
  public function setBundleSplits($bundleSplits)
  {
    $this->bundleSplits = $bundleSplits;
  }
  
  public function getBundleSplits()
  {
    return $this->bundleSplits;
  }
}


class_alias(ApkSplits::class, 'Google_Service_Testing_ApkSplits');
