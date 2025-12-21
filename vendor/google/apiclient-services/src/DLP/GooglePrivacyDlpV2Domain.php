<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Domain extends \Google\Collection
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_AI = 'AI';
  
  public const CATEGORY_CODE = 'CODE';
  protected $collection_key = 'signals';
  
  public $category;
  
  public $signals;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setSignals($signals)
  {
    $this->signals = $signals;
  }
  
  public function getSignals()
  {
    return $this->signals;
  }
}


class_alias(GooglePrivacyDlpV2Domain::class, 'Google_Service_DLP_GooglePrivacyDlpV2Domain');
