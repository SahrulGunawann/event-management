<?php


namespace Google\Service\AndroidPublisher;

class TestPurchaseContext extends \Google\Model
{
  
  public const FOP_TYPE_FOP_TYPE_UNSPECIFIED = 'FOP_TYPE_UNSPECIFIED';
  
  public const FOP_TYPE_TEST = 'TEST';
  
  public $fopType;

  
  public function setFopType($fopType)
  {
    $this->fopType = $fopType;
  }
  
  public function getFopType()
  {
    return $this->fopType;
  }
}


class_alias(TestPurchaseContext::class, 'Google_Service_AndroidPublisher_TestPurchaseContext');
