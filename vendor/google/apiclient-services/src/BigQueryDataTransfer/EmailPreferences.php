<?php


namespace Google\Service\BigQueryDataTransfer;

class EmailPreferences extends \Google\Model
{
  
  public $enableFailureEmail;

  
  public function setEnableFailureEmail($enableFailureEmail)
  {
    $this->enableFailureEmail = $enableFailureEmail;
  }
  
  public function getEnableFailureEmail()
  {
    return $this->enableFailureEmail;
  }
}


class_alias(EmailPreferences::class, 'Google_Service_BigQueryDataTransfer_EmailPreferences');
