<?php


namespace Google\Service\AdExchangeBuyer;

class MarketplaceLabel extends \Google\Model
{
  public $accountId;
  public $createTimeMs;
  protected $deprecatedMarketplaceDealPartyType = MarketplaceDealParty::class;
  protected $deprecatedMarketplaceDealPartyDataType = '';
  public $label;

  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  public function getAccountId()
  {
    return $this->accountId;
  }
  public function setCreateTimeMs($createTimeMs)
  {
    $this->createTimeMs = $createTimeMs;
  }
  public function getCreateTimeMs()
  {
    return $this->createTimeMs;
  }
  
  public function setDeprecatedMarketplaceDealParty(MarketplaceDealParty $deprecatedMarketplaceDealParty)
  {
    $this->deprecatedMarketplaceDealParty = $deprecatedMarketplaceDealParty;
  }
  
  public function getDeprecatedMarketplaceDealParty()
  {
    return $this->deprecatedMarketplaceDealParty;
  }
  public function setLabel($label)
  {
    $this->label = $label;
  }
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(MarketplaceLabel::class, 'Google_Service_AdExchangeBuyer_MarketplaceLabel');
