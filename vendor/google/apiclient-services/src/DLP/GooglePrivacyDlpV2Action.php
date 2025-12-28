<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Action extends \Google\Model
{
  protected $deidentifyType = GooglePrivacyDlpV2Deidentify::class;
  protected $deidentifyDataType = '';
  protected $jobNotificationEmailsType = GooglePrivacyDlpV2JobNotificationEmails::class;
  protected $jobNotificationEmailsDataType = '';
  protected $pubSubType = GooglePrivacyDlpV2PublishToPubSub::class;
  protected $pubSubDataType = '';
  protected $publishFindingsToCloudDataCatalogType = GooglePrivacyDlpV2PublishFindingsToCloudDataCatalog::class;
  protected $publishFindingsToCloudDataCatalogDataType = '';
  protected $publishFindingsToDataplexCatalogType = GooglePrivacyDlpV2PublishFindingsToDataplexCatalog::class;
  protected $publishFindingsToDataplexCatalogDataType = '';
  protected $publishSummaryToCsccType = GooglePrivacyDlpV2PublishSummaryToCscc::class;
  protected $publishSummaryToCsccDataType = '';
  protected $publishToStackdriverType = GooglePrivacyDlpV2PublishToStackdriver::class;
  protected $publishToStackdriverDataType = '';
  protected $saveFindingsType = GooglePrivacyDlpV2SaveFindings::class;
  protected $saveFindingsDataType = '';

  
  public function setDeidentify(GooglePrivacyDlpV2Deidentify $deidentify)
  {
    $this->deidentify = $deidentify;
  }
  
  public function getDeidentify()
  {
    return $this->deidentify;
  }
  
  public function setJobNotificationEmails(GooglePrivacyDlpV2JobNotificationEmails $jobNotificationEmails)
  {
    $this->jobNotificationEmails = $jobNotificationEmails;
  }
  
  public function getJobNotificationEmails()
  {
    return $this->jobNotificationEmails;
  }
  
  public function setPubSub(GooglePrivacyDlpV2PublishToPubSub $pubSub)
  {
    $this->pubSub = $pubSub;
  }
  
  public function getPubSub()
  {
    return $this->pubSub;
  }
  
  public function setPublishFindingsToCloudDataCatalog(GooglePrivacyDlpV2PublishFindingsToCloudDataCatalog $publishFindingsToCloudDataCatalog)
  {
    $this->publishFindingsToCloudDataCatalog = $publishFindingsToCloudDataCatalog;
  }
  
  public function getPublishFindingsToCloudDataCatalog()
  {
    return $this->publishFindingsToCloudDataCatalog;
  }
  
  public function setPublishFindingsToDataplexCatalog(GooglePrivacyDlpV2PublishFindingsToDataplexCatalog $publishFindingsToDataplexCatalog)
  {
    $this->publishFindingsToDataplexCatalog = $publishFindingsToDataplexCatalog;
  }
  
  public function getPublishFindingsToDataplexCatalog()
  {
    return $this->publishFindingsToDataplexCatalog;
  }
  
  public function setPublishSummaryToCscc(GooglePrivacyDlpV2PublishSummaryToCscc $publishSummaryToCscc)
  {
    $this->publishSummaryToCscc = $publishSummaryToCscc;
  }
  
  public function getPublishSummaryToCscc()
  {
    return $this->publishSummaryToCscc;
  }
  
  public function setPublishToStackdriver(GooglePrivacyDlpV2PublishToStackdriver $publishToStackdriver)
  {
    $this->publishToStackdriver = $publishToStackdriver;
  }
  
  public function getPublishToStackdriver()
  {
    return $this->publishToStackdriver;
  }
  
  public function setSaveFindings(GooglePrivacyDlpV2SaveFindings $saveFindings)
  {
    $this->saveFindings = $saveFindings;
  }
  
  public function getSaveFindings()
  {
    return $this->saveFindings;
  }
}


class_alias(GooglePrivacyDlpV2Action::class, 'Google_Service_DLP_GooglePrivacyDlpV2Action');
