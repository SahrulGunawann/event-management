<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualitySpecPostScanActionsRecipients extends \Google\Collection
{
  protected $collection_key = 'emails';
  
  public $emails;

  
  public function setEmails($emails)
  {
    $this->emails = $emails;
  }
  
  public function getEmails()
  {
    return $this->emails;
  }
}


class_alias(GoogleCloudDataplexV1DataQualitySpecPostScanActionsRecipients::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualitySpecPostScanActionsRecipients');
