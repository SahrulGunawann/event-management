<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2HybridContentItem extends \Google\Model
{
  protected $findingDetailsType = GooglePrivacyDlpV2HybridFindingDetails::class;
  protected $findingDetailsDataType = '';
  protected $itemType = GooglePrivacyDlpV2ContentItem::class;
  protected $itemDataType = '';

  
  public function setFindingDetails(GooglePrivacyDlpV2HybridFindingDetails $findingDetails)
  {
    $this->findingDetails = $findingDetails;
  }
  
  public function getFindingDetails()
  {
    return $this->findingDetails;
  }
  
  public function setItem(GooglePrivacyDlpV2ContentItem $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
}


class_alias(GooglePrivacyDlpV2HybridContentItem::class, 'Google_Service_DLP_GooglePrivacyDlpV2HybridContentItem');
