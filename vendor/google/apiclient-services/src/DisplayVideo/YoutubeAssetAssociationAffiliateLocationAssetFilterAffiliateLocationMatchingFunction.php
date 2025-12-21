<?php


namespace Google\Service\DisplayVideo;

class YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationMatchingFunction extends \Google\Collection
{
  protected $collection_key = 'chains';
  protected $chainsType = YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationChain::class;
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


class_alias(YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationMatchingFunction::class, 'Google_Service_DisplayVideo_YoutubeAssetAssociationAffiliateLocationAssetFilterAffiliateLocationMatchingFunction');
