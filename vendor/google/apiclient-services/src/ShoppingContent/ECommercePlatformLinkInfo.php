<?php


namespace Google\Service\ShoppingContent;

class ECommercePlatformLinkInfo extends \Google\Model
{
  
  public $externalAccountId;

  
  public function setExternalAccountId($externalAccountId)
  {
    $this->externalAccountId = $externalAccountId;
  }
  
  public function getExternalAccountId()
  {
    return $this->externalAccountId;
  }
}


class_alias(ECommercePlatformLinkInfo::class, 'Google_Service_ShoppingContent_ECommercePlatformLinkInfo');
