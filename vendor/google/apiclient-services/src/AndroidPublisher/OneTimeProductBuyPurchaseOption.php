<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductBuyPurchaseOption extends \Google\Model
{
  
  public $legacyCompatible;
  
  public $multiQuantityEnabled;

  
  public function setLegacyCompatible($legacyCompatible)
  {
    $this->legacyCompatible = $legacyCompatible;
  }
  
  public function getLegacyCompatible()
  {
    return $this->legacyCompatible;
  }
  
  public function setMultiQuantityEnabled($multiQuantityEnabled)
  {
    $this->multiQuantityEnabled = $multiQuantityEnabled;
  }
  
  public function getMultiQuantityEnabled()
  {
    return $this->multiQuantityEnabled;
  }
}


class_alias(OneTimeProductBuyPurchaseOption::class, 'Google_Service_AndroidPublisher_OneTimeProductBuyPurchaseOption');
