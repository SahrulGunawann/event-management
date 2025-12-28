<?php


namespace Google\Service\Walletobjects;

class DetailsTemplateOverride extends \Google\Collection
{
  protected $collection_key = 'detailsItemInfos';
  protected $detailsItemInfosType = DetailsItemInfo::class;
  protected $detailsItemInfosDataType = 'array';

  
  public function setDetailsItemInfos($detailsItemInfos)
  {
    $this->detailsItemInfos = $detailsItemInfos;
  }
  
  public function getDetailsItemInfos()
  {
    return $this->detailsItemInfos;
  }
}


class_alias(DetailsTemplateOverride::class, 'Google_Service_Walletobjects_DetailsTemplateOverride');
