<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class MobileApplicationTargeting extends \Google\Model
{
  protected $firstPartyTargetingType = FirstPartyMobileApplicationTargeting::class;
  protected $firstPartyTargetingDataType = '';

  
  public function setFirstPartyTargeting(FirstPartyMobileApplicationTargeting $firstPartyTargeting)
  {
    $this->firstPartyTargeting = $firstPartyTargeting;
  }
  
  public function getFirstPartyTargeting()
  {
    return $this->firstPartyTargeting;
  }
}


class_alias(MobileApplicationTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_MobileApplicationTargeting');
