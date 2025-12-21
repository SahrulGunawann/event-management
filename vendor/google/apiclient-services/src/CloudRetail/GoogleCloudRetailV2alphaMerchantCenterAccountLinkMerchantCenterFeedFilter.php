<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaMerchantCenterAccountLinkMerchantCenterFeedFilter extends \Google\Model
{
  
  public $dataSourceId;
  
  public $primaryFeedId;
  
  public $primaryFeedName;

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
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


class_alias(GoogleCloudRetailV2alphaMerchantCenterAccountLinkMerchantCenterFeedFilter::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaMerchantCenterAccountLinkMerchantCenterFeedFilter');
