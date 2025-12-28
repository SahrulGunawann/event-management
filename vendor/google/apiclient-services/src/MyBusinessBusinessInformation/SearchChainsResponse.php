<?php


namespace Google\Service\MyBusinessBusinessInformation;

class SearchChainsResponse extends \Google\Collection
{
  protected $collection_key = 'chains';
  protected $chainsType = Chain::class;
  protected $chainsDataType = 'array';

  
  public function setChains($chains)
  {
    $this->chains = $chains;
  }
  
  public function getChains()
  {
    return $this->chains;
  }
}


class_alias(SearchChainsResponse::class, 'Google_Service_MyBusinessBusinessInformation_SearchChainsResponse');
