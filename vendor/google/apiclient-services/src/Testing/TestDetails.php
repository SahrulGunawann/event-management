<?php


namespace Google\Service\Testing;

class TestDetails extends \Google\Collection
{
  protected $collection_key = 'progressMessages';
  
  public $errorMessage;
  
  public $progressMessages;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setProgressMessages($progressMessages)
  {
    $this->progressMessages = $progressMessages;
  }
  
  public function getProgressMessages()
  {
    return $this->progressMessages;
  }
}


class_alias(TestDetails::class, 'Google_Service_Testing_TestDetails');
