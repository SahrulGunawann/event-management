<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileAction extends \Google\Model
{
  protected $exportDataType = GooglePrivacyDlpV2Export::class;
  protected $exportDataDataType = '';
  protected $pubSubNotificationType = GooglePrivacyDlpV2PubSubNotification::class;
  protected $pubSubNotificationDataType = '';
  protected $publishToChronicleType = GooglePrivacyDlpV2PublishToChronicle::class;
  protected $publishToChronicleDataType = '';
  protected $publishToDataplexCatalogType = GooglePrivacyDlpV2PublishToDataplexCatalog::class;
  protected $publishToDataplexCatalogDataType = '';
  protected $publishToSccType = GooglePrivacyDlpV2PublishToSecurityCommandCenter::class;
  protected $publishToSccDataType = '';
  protected $tagResourcesType = GooglePrivacyDlpV2TagResources::class;
  protected $tagResourcesDataType = '';

  
  public function setExportData(GooglePrivacyDlpV2Export $exportData)
  {
    $this->exportData = $exportData;
  }
  
  public function getExportData()
  {
    return $this->exportData;
  }
  
  public function setPubSubNotification(GooglePrivacyDlpV2PubSubNotification $pubSubNotification)
  {
    $this->pubSubNotification = $pubSubNotification;
  }
  
  public function getPubSubNotification()
  {
    return $this->pubSubNotification;
  }
  
  public function setPublishToChronicle(GooglePrivacyDlpV2PublishToChronicle $publishToChronicle)
  {
    $this->publishToChronicle = $publishToChronicle;
  }
  
  public function getPublishToChronicle()
  {
    return $this->publishToChronicle;
  }
  
  public function setPublishToDataplexCatalog(GooglePrivacyDlpV2PublishToDataplexCatalog $publishToDataplexCatalog)
  {
    $this->publishToDataplexCatalog = $publishToDataplexCatalog;
  }
  
  public function getPublishToDataplexCatalog()
  {
    return $this->publishToDataplexCatalog;
  }
  
  public function setPublishToScc(GooglePrivacyDlpV2PublishToSecurityCommandCenter $publishToScc)
  {
    $this->publishToScc = $publishToScc;
  }
  
  public function getPublishToScc()
  {
    return $this->publishToScc;
  }
  
  public function setTagResources(GooglePrivacyDlpV2TagResources $tagResources)
  {
    $this->tagResources = $tagResources;
  }
  
  public function getTagResources()
  {
    return $this->tagResources;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileAction::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileAction');
