<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2betaMerchantCenterAccountLinkMerchantCenterFeedFilter extends \Google\Model
{
  
  public $primaryFeedId;
  
  public $primaryFeedName;

  
  public function setPrimaryFeedId($primaryFeedId)
  {
    $this->primaryFeedId = $primaryFeedId;
  }
  
  public function getPrimaryFeedId()
  {
    return $this->primaryFeedId;
  }
  
  public function setPrimaryFeedName($primaryFeedName)
  {
    $this->primaryFeedName = $primaryFeedName;
  }
  
  public function getPrimaryFeedName()
  {
    return $this->primaryFeedName;
  }
}


class_alias(GoogleCloudRetailV2betaMerchantCenterAccountLinkMerchantCenterFeedFilter::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2betaMerchantCenterAccountLinkMerchantCenterFeedFilter');
