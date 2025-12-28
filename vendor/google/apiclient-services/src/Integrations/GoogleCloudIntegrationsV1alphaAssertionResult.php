<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaAssertionResult extends \Google\Model
{
  
  public const STATUS_ASSERTION_STATUS_UNSPECIFIED = 'ASSERTION_STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCEEDED = 'SUCCEEDED';
  
  public const STATUS_FAILED = 'FAILED';
  protected $assertionType = GoogleCloudIntegrationsV1alphaAssertion::class;
  protected $assertionDataType = '';
  
  public $failureMessage;
  
  public $status;
  
  public $taskName;
  
  public $taskNumber;

  
  public function setAssertion(GoogleCloudIntegrationsV1alphaAssertion $assertion)
  {
    $this->assertion = $assertion;
  }
  
  public function getAssertion()
  {
    return $this->assertion;
  }
  
  public function setFailureMessage($failureMessage)
  {
    $this->failureMessage = $failureMessage;
  }
  
  public function getFailureMessage()
  {
    return $this->failureMessage;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaAssertionResult::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaAssertionResult');
