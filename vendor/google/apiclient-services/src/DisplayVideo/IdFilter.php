<?php


namespace Google\Service\DisplayVideo;

class IdFilter extends \Google\Collection
{
  protected $collection_key = 'mediaProductIds';
  
  public $adGroupAdIds;
  
  public $adGroupIds;
  
  public $adGroupQaIds;
  
  public $campaignIds;
  
  public $insertionOrderIds;
  
  public $lineItemIds;
  
  public $lineItemQaIds;
  
  public $mediaProductIds;

  
  public function setAdGroupAdIds($adGroupAdIds)
  {
    $this->adGroupAdIds = $adGroupAdIds;
  }
  
  public function getAdGroupAdIds()
  {
    return $this->adGroupAdIds;
  }
  
  public function setAdGroupIds($adGroupIds)
  {
    $this->adGroupIds = $adGroupIds;
  }
  
  public function getAdGroupIds()
  {
    return $this->adGroupIds;
  }
  
  public function setAdGroupQaIds($adGroupQaIds)
  {
    $this->adGroupQaIds = $adGroupQaIds;
  }
  
  public function getAdGroupQaIds()
  {
    return $this->adGroupQaIds;
  }
  
  public function setCampaignIds($campaignIds)
  {
    $this->campaignIds = $campaignIds;
  }
  
  public function getCampaignIds()
  {
    return $this->campaignIds;
  }
  
  public function setInsertionOrderIds($insertionOrderIds)
  {
    $this->insertionOrderIds = $insertionOrderIds;
  }
  
  public function getInsertionOrderIds()
  {
    return $this->insertionOrderIds;
  }
  
  public function setLineItemIds($lineItemIds)
  {
    $this->lineItemIds = $lineItemIds;
  }
  
  public function getLineItemIds()
  {
    return $this->lineItemIds;
  }
  
  public function setLineItemQaIds($lineItemQaIds)
  {
    $this->lineItemQaIds = $lineItemQaIds;
  }
  
  public function getLineItemQaIds()
  {
    return $this->lineItemQaIds;
  }
  
  public function setMediaProductIds($mediaProductIds)
  {
    $this->mediaProductIds = $mediaProductIds;
  }
  
  public function getMediaProductIds()
  {
    return $this->mediaProductIds;
  }
}


class_alias(IdFilter::class, 'Google_Service_DisplayVideo_IdFilter');
