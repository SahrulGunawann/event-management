<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ReidentifyContentResponse extends \Google\Model
{
  protected $itemType = GooglePrivacyDlpV2ContentItem::class;
  protected $itemDataType = '';
  protected $overviewType = GooglePrivacyDlpV2TransformationOverview::class;
  protected $overviewDataType = '';

  
  public function setItem(GooglePrivacyDlpV2ContentItem $item)
  {
    $this->item = $item;
  }
  
  public function getItem()
  {
    return $this->item;
  }
  
  public function setOverview(GooglePrivacyDlpV2TransformationOverview $overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
}


class_alias(GooglePrivacyDlpV2ReidentifyContentResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ReidentifyContentResponse');
