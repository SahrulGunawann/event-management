<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2HybridInspectJobTriggerRequest extends \Google\Model
{
  protected $hybridItemType = GooglePrivacyDlpV2HybridContentItem::class;
  protected $hybridItemDataType = '';

  
  public function setHybridItem(GooglePrivacyDlpV2HybridContentItem $hybridItem)
  {
    $this->hybridItem = $hybridItem;
  }
  
  public function getHybridItem()
  {
    return $this->hybridItem;
  }
}


class_alias(GooglePrivacyDlpV2HybridInspectJobTriggerRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2HybridInspectJobTriggerRequest');
