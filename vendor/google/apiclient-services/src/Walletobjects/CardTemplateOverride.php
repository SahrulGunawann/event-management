<?php


namespace Google\Service\Walletobjects;

class CardTemplateOverride extends \Google\Collection
{
  protected $collection_key = 'cardRowTemplateInfos';
  protected $cardRowTemplateInfosType = CardRowTemplateInfo::class;
  protected $cardRowTemplateInfosDataType = 'array';

  
  public function setCardRowTemplateInfos($cardRowTemplateInfos)
  {
    $this->cardRowTemplateInfos = $cardRowTemplateInfos;
  }
  
  public function getCardRowTemplateInfos()
  {
    return $this->cardRowTemplateInfos;
  }
}


class_alias(CardTemplateOverride::class, 'Google_Service_Walletobjects_CardTemplateOverride');
