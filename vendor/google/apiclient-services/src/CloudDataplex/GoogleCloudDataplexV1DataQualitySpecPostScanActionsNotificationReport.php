<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualitySpecPostScanActionsNotificationReport extends \Google\Model
{
  protected $jobEndTriggerType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsJobEndTrigger::class;
  protected $jobEndTriggerDataType = '';
  protected $jobFailureTriggerType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsJobFailureTrigger::class;
  protected $jobFailureTriggerDataType = '';
  protected $recipientsType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsRecipients::class;
  protected $recipientsDataType = '';
  protected $scoreThresholdTriggerType = GoogleCloudDataplexV1DataQualitySpecPostScanActionsScoreThresholdTrigger::class;
  protected $scoreThresholdTriggerDataType = '';

  
  public function setJobEndTrigger(GoogleCloudDataplexV1DataQualitySpecPostScanActionsJobEndTrigger $jobEndTrigger)
  {
    $this->jobEndTrigger = $jobEndTrigger;
  }
  
  public function getJobEndTrigger()
  {
    return $this->jobEndTrigger;
  }
  
  public function setJobFailureTrigger(GoogleCloudDataplexV1DataQualitySpecPostScanActionsJobFailureTrigger $jobFailureTrigger)
  {
    $this->jobFailureTrigger = $jobFailureTrigger;
  }
  
  public function getJobFailureTrigger()
  {
    return $this->jobFailureTrigger;
  }
  
  public function setRecipients(GoogleCloudDataplexV1DataQualitySpecPostScanActionsRecipients $recipients)
  {
    $this->recipients = $recipients;
  }
  
  public function getRecipients()
  {
    return $this->recipients;
  }
  
  public function setScoreThresholdTrigger(GoogleCloudDataplexV1DataQualitySpecPostScanActionsScoreThresholdTrigger $scoreThresholdTrigger)
  {
    $this->scoreThresholdTrigger = $scoreThresholdTrigger;
  }
  
  public function getScoreThresholdTrigger()
  {
    return $this->scoreThresholdTrigger;
  }
}


class_alias(GoogleCloudDataplexV1DataQualitySpecPostScanActionsNotificationReport::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualitySpecPostScanActionsNotificationReport');
